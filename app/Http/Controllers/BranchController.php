<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class BranchController extends Controller
{
    /**
     * صفحة فرع: معرة مصرين أو كفرعويد.
     */
    public function __invoke(string $slug): View
    {
        $branch = config("teer.branches.$slug");

        abort_unless(is_array($branch), 404);

        return view('pages.branch', [
            'slug' => $slug,
            'branch' => $branch,
            'phones' => collect($branch['phones'] ?? [])->mapWithKeys(fn (string $key): array => [$key => config("teer.contacts.$key")])->filter(),
        ]);
    }
}
