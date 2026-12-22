<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CoverageArea;
use App\Models\Governorate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CoverageController extends Controller
{
    /**
     * صفحة "مناطق التغطية" في لوحة التحكم.
     */
    public function index(): View
    {
        $governorates = Governorate::query()->with('areas')->orderBy('sort')->orderBy('id')->get();

        return view('admin.coverage', [
            'governorates' => $governorates,
            'missing' => array_values(array_diff(Governorate::NAMES, $governorates->pluck('name')->all())),
        ]);
    }

    public function storeGovernorate(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', Rule::in(Governorate::NAMES), Rule::unique('governorates', 'name')],
        ], [
            'name.unique' => 'هذه المحافظة موجودة في القائمة.',
        ], ['name' => 'المحافظة']);

        $governorate = Governorate::query()->create([
            'name' => $data['name'],
            'sort' => (int) Governorate::query()->max('sort') + 1,
        ]);

        return redirect()->to(route('admin.coverage').'#'.$governorate->anchor())
            ->with('status', 'تمت إضافة محافظة '.$governorate->name.' ✓ أضف مناطقها الآن.');
    }

    public function destroyGovernorate(Governorate $governorate): RedirectResponse
    {
        $governorate->delete();

        return redirect()->route('admin.coverage')->with('status', 'تم حذف محافظة '.$governorate->name.' ومناطقها');
    }

    public function storeArea(Request $request, Governorate $governorate): RedirectResponse
    {
        $data = $this->validateArea($request, $governorate);

        $governorate->areas()->create([
            'name' => $data['name'],
            'sort' => (int) $governorate->areas()->max('sort') + 1,
        ]);

        return redirect()->to(route('admin.coverage').'#'.$governorate->anchor())->with('status', 'تمت إضافة المنطقة ✓');
    }

    public function updateArea(Request $request, CoverageArea $area): RedirectResponse
    {
        $data = $this->validateArea($request, $area->governorate, $area);

        $area->update(['name' => $data['name']]);

        return redirect()->to(route('admin.coverage').'#'.$area->governorate->anchor())->with('status', 'تم حفظ التعديل ✓');
    }

    public function destroyArea(CoverageArea $area): RedirectResponse
    {
        $area->delete();

        return redirect()->to(route('admin.coverage').'#'.$area->governorate->anchor())->with('status', 'تم حذف منطقة '.$area->name);
    }

    /**
     * @return array{name: string}
     */
    private function validateArea(Request $request, Governorate $governorate, ?CoverageArea $area = null): array
    {
        $request->merge(['name' => trim((string) $request->input('name'))]);

        return $request->validateWithBag('area'.($area?->id ?? 'new'.$governorate->id), [
            'name' => [
                'required', 'string', 'max:80',
                Rule::unique('coverage_areas', 'name')->where('governorate_id', $governorate->id)->ignore($area?->id),
            ],
        ], [
            'name.required' => 'اكتب اسم المنطقة.',
            'name.unique' => 'هذه المنطقة موجودة في محافظة '.$governorate->name.'.',
        ], ['name' => 'اسم المنطقة']);
    }
}
