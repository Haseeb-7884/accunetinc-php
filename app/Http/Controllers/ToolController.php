<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\Guides;
use Illuminate\View\View;

/** The free IT tools. The checks themselves run in CheckerController. */
class ToolController extends Controller
{
    /** The page of a checker: the card of the service it belongs to, opened on the checker. */
    public function checker(string $checker): View
    {
        return view('tools.checker', [
            'checker' => config("checkers.{$checker}"),
            'service' => Content::services()->first(fn (array $s) => Guides::for($s)['checker'] === $checker) ?? abort(404),
        ]);
    }

    public function systemCheck(): View
    {
        return view('tools.system-check');
    }
}
