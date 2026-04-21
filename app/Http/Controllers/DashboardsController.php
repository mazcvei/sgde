<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DashboardsController extends Controller
{
    public function index()
    {
      
        if (is_admin()) {
            $totalDocuments = \App\Models\Document::count();
            $documentsByCategory = DB::table('categories')
                ->leftJoin('documents', function ($join) {
                    $join->on('categories.id', '=', 'documents.category_id')->
                        whereNotNull('documents.created_at');
                })
                ->select(
                    'categories.name',
                    DB::raw('COUNT(documents.id) as total')
                )
                ->groupBy('categories.name')
                ->pluck('total', 'categories.name');


            $documentsByMonth = Document::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
                ->whereYear('created_at', now()->year)
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $documentsByMonthResult = [];

            for ($month = 1; $month <= 12; $month++) {
                $documentsByMonthResult[] = $documentsByMonth[$month] ?? 0;
            }
            $logs = \App\Models\AuditLog::with('user')->latest()->take(15)->get();

        
        } else {
            $totalDocuments = \App\Models\Document::where('user_id', Auth::id())->count();

            $documentsByCategory = DB::table('categories')
                ->leftJoin('documents', function ($join) {
                    $join->on('categories.id', '=', 'documents.category_id')
                        ->where('documents.user_id', Auth::id());
                })
                ->select(
                    'categories.name',
                    DB::raw('COUNT(documents.id) as total')
                )
                ->groupBy('categories.name')
                ->pluck('total', 'categories.name');
              

            $documentsByMonth = Document::select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
                ->whereYear('created_at', now()->year)
                ->where('user_id', Auth::id())
                ->groupBy('month')
                ->pluck('total', 'month')
                ->toArray();

            $documentsByMonthResult = [];

            for ($month = 1; $month <= 12; $month++) {
                $documentsByMonthResult[] = $documentsByMonth[$month] ?? 0;
            }

            $logs = \App\Models\AuditLog::where('user_id', Auth::id())->latest()->take(15)->get();


       
        }
        $totalEmployees = \App\Models\User::where('role_id', 2)->count();
        $categoriesLabels = $documentsByCategory->keys()->toArray();
        $categoriesData = $documentsByCategory->values()->toArray();    
        return view('dashboard', compact('totalDocuments', 'totalEmployees', 'documentsByMonthResult', 'categoriesLabels', 'categoriesData', 'logs' ));
    }

    public function profile()
    {
        $user = auth()->user();
        return view('profile.edit', compact('user'));
    }

    public function updateProfile(UpdateProfileRequest $request)
    {
        $user = auth()->user();

        $user->update([
            'name' => $request->name,
            'lastname' => $request->lastname,
            'email' => $request->email,
            'dni' => $request->dni,
        ]);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password),
            ]);
        }

        return redirect()->back()->with('success', 'Perfil actualizado correctamente');
    }
}

