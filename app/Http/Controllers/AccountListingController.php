<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListingRequest;
use App\Models\Category;
use App\Models\Listing;
use App\Models\Region;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AccountListingController extends Controller
{
    private const FIELDS = ['category_id', 'region_id', 'title', 'description', 'price'];

    public function index(Request $request)
    {
        $status = $request->query('status');
        $valid = [Listing::STATUS_PENDING, Listing::STATUS_APPROVED, Listing::STATUS_REJECTED];

        $listings = $request->user()->listings()
            ->with(['images', 'region', 'category'])
            ->when(in_array($status, $valid, true), fn($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = $request->user()->listings()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('account.listings.index', compact('listings', 'counts', 'status'));
    }

    public function create()
    {
        return view('account.listings.create', $this->formData());
    }

    public function store(ListingRequest $request)
    {
        $listing = new Listing($request->safe()->only(self::FIELDS));
        $listing->is_featured = $request->boolean('is_featured');
        $listing->payment_receipt = $request->file('payment_receipt')->store('receipts'); // قرص خاص
        $listing->user_id = $request->user()->id;
        $listing->save();

        $this->storeImages($listing, $request->file('images', []));

        return redirect()->route('account.listings.index')
            ->with('status', __('تم إرسال إعلانك للمراجعة، وسيظهر بعد موافقة الإدارة.'));
    }

    public function edit(Listing $listing)
    {
        Gate::authorize('manage', $listing);

        $listing->load('images');

        return view('account.listings.edit', $this->formData() + ['listing' => $listing]);
    }

    public function update(ListingRequest $request, Listing $listing)
    {
        Gate::authorize('manage', $listing);

        $toRemove = $listing->images()->whereIn('id', $request->input('remove_images', []))->get();
        $newFiles = $request->file('images', []);
        $remaining = $listing->images()->count() - $toRemove->count() + count($newFiles);

        if ($remaining < 1 || $remaining > 5) {
            throw ValidationException::withMessages([
                'images' => __('عدد صور الإعلان يجب أن يكون بين 1 و 5.'),
            ]);
        }

        $listing->fill($request->safe()->only(self::FIELDS));

        // التمييز بيتفعّل فقط من هون، وما بيتلغى من طرف المعلن
        if ($request->boolean('is_featured')) {
            $listing->is_featured = true;
        }

        if ($request->hasFile('payment_receipt')) {
            if ($listing->payment_receipt) {
                Storage::delete($listing->payment_receipt);
            }
            $listing->payment_receipt = $request->file('payment_receipt')->store('receipts');
        }

        // أي تعديل = إعادة للمراجعة
        $listing->status = Listing::STATUS_PENDING;
        $listing->sold_at = null;
        $listing->rejection_reason = null;
        $listing->save();

        foreach ($toRemove as $image) {
            Storage::disk('public')->delete($image->path);
            $image->delete();
        }
        $this->storeImages($listing, $newFiles);

        return redirect()->route('account.listings.index')
            ->with('status', __('تم حفظ التعديلات وإرسال الإعلان للمراجعة من جديد.'));
    }

    public function destroy(Listing $listing)
    {
        Gate::authorize('manage', $listing);

        foreach ($listing->images as $image) {
            Storage::disk('public')->delete($image->path);
        }
        if ($listing->payment_receipt) {
            Storage::delete($listing->payment_receipt);
        }
        $listing->delete();

        return redirect()->route('account.listings.index')->with('status', __('تم حذف الإعلان.'));
    }

    private function formData(): array
    {
        return [
            'categories' => Category::orderBy('sort_order')->get(),
            'regions' => Region::orderBy('sort_order')->get(),
        ];
    }

    private function storeImages(Listing $listing, array $files): void
    {
        $order = (int) $listing->images()->max('sort_order');

        foreach ($files as $file) {
            $listing->images()->create([
                'path' => $file->store('listings', 'public'),
                'sort_order' => ++$order,
            ]);
        }
    }
}
