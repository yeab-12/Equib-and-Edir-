<?php
namespace App\Http\Controllers;
use App\Support\DemoData;
use Illuminate\Http\Request;
class DemoSearchController extends Controller {
    public function __invoke(Request $request)
    {
        $q = (string) $request->query('q', '');
        return response()->json(['results' => DemoData::globalSearch($q)]);
    }
}
