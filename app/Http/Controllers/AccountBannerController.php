<?php

namespace App\Http\Controllers;

use App\Http\Requests\BannerRequest;
use App\Models\Banner;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class AccountBannerController extends Controller
{
    public function index(Request $request)
    {
        $banners = $request->user()->banners()
            ->with('company')
            ->latest('banners.created_at')
            ->paginate(10);

        return view('account.banners.index', compact('banners'));
    }

    public function create(Request $request)
    {
        return view('account.banners.create', [
            'companies' => $request->user()->companies()->orderBy('name')->get(),
        ]);
    }

    public function store(BannerRequest $request)
    {
        $self = $request->input('design_mode') === Banner::MODE_SELF;

        DB::transaction(function () use ($request, $self) {
            $company = $this->saveCompany($request, $request->user());

            $banner = new Banner();
            $banner->company_id = $company->id;
            $banner->design_mode = $request->input('design_mode');
            $banner->link_url = $request->input('link_url');

            if ($self) {
                $banner->duration_days = (int) $request->input('duration_days');
                $banner->desktop_image = $request->file('desktop_image')->store('banners', 'public');
                $banner->mobile_image = $request->file('mobile_image')->store('banners', 'public');
                $banner->payment_receipt = $request->file('payment_receipt')->store('banner-receipts'); // قرص خاص
                $banner->status = Banner::STATUS_PENDING;
            } else {
                $banner->brief = $request->input('brief');
                $banner->status = Banner::STATUS_AWAITING_DESIGN;
            }

            $banner->save();
        });

        return redirect()->route('account.banners.index')->with('status', $self
            ? __('تم إرسال البانر للمراجعة، وسيظهر بعد موافقة الإدارة.')
            : __('تم استلام طلب التصميم، وسيتواصل معك فريقنا عبر واتساب قريباً.'));
    }

    public function edit(Banner $banner)
    {
        Gate::authorize('manage', $banner);

        $banner->load('company');

        return view('account.banners.edit', [
            'banner' => $banner,
            'companies' => collect([$banner->company]),
        ]);
    }

    public function update(BannerRequest $request, Banner $banner)
    {
        Gate::authorize('manage', $banner);

        DB::transaction(function () use ($request, $banner) {
            $this->saveCompany($request, $request->user(), $banner->company);
            $banner->link_url = $request->input('link_url');

            if ($banner->design_mode === Banner::MODE_SELF) {
                $banner->duration_days = (int) $request->input('duration_days');

                foreach (['desktop_image', 'mobile_image'] as $field) {
                    if ($request->hasFile($field)) {
                        if ($banner->{$field}) {
                            Storage::disk('public')->delete($banner->{$field});
                        }
                        $banner->{$field} = $request->file($field)->store('banners', 'public');
                    }
                }

                if ($request->hasFile('payment_receipt')) {
                    if ($banner->payment_receipt) {
                        Storage::delete($banner->payment_receipt);
                    }
                    $banner->payment_receipt = $request->file('payment_receipt')->store('banner-receipts');
                }
            } else {
                $banner->brief = $request->input('brief');
            }

            // أي تعديل = رجوع للمراجعة (أو لانتظار التصميم إذا ما في صور بعد)
            $banner->status = ($banner->desktop_image && $banner->mobile_image)
                ? Banner::STATUS_PENDING
                : Banner::STATUS_AWAITING_DESIGN;
            $banner->rejection_reason = null;
            $banner->starts_at = null;
            $banner->ends_at = null;
            $banner->save();
        });

        return redirect()->route('account.banners.index')
            ->with('status', __('تم حفظ التعديلات وإعادة البانر للمراجعة.'));
    }

    public function destroy(Banner $banner)
    {
        Gate::authorize('manage', $banner);

        $banner->delete(); // الصور والإشعار بتنمسح من حدث الحذف بالموديل

        return redirect()->route('account.banners.index')->with('status', __('تم حذف البانر.'));
    }

    private function saveCompany(Request $request, User $user, ?Company $company = null): Company
    {
        if (! $company) {
            if ($request->filled('company_id')) {
                $company = $user->companies()->findOrFail($request->input('company_id'));
            } else {
                $company = new Company();
                $company->user_id = $user->id;
            }
        }

        $company->fill([
            'name' => $request->input('company_name'),
            'whatsapp' => $request->input('company_whatsapp'),
            'website' => $request->input('company_website'),
            'description' => $request->input('company_description'),
        ]);

        if ($request->hasFile('company_logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $company->logo_path = $request->file('company_logo')->store('company-logos', 'public');
        }

        $company->save();

        return $company;
    }
}