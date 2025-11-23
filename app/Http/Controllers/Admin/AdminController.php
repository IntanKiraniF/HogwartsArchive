<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Jurusan;
use App\Models\Like;
use App\Models\Comment;
use App\Models\Share;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class AdminController extends Controller
{
    public function index()
    {
        // Statistik total
        $totalNews    = News::count();
        $totalGallery = Gallery::count();
        $totalJurusan = Jurusan::count();
        $users_count  = User::where('role', 'admin')->count();

        // Statistik harian (hari ini)
        $todayNews    = News::whereDate('created_at', today())->count();
        $todayGallery = Gallery::whereDate('created_at', today())->count();
        $todayJurusan = Jurusan::whereDate('created_at', today())->count();

        // Statistik bulanan (bulan ini)
        $monthNews    = News::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $monthGallery = Gallery::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $monthJurusan = Jurusan::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();

        // Data chart upload (6 bulan terakhir atau bisa dipakai untuk 1 bulan)
        $chartLabels   = [];
        $chartNews     = [];
        $chartGallery  = [];
        $chartJurusan  = [];

        // Ambil 6 bulan ke belakang agar chart tidak kosong, bisa dipakai juga hanya untuk bulan ini
        for ($i = 5; $i >= 0; $i--) {
            $date     = now()->subMonths($i);
            $month    = $date->format('M');
            $year     = $date->year;

            $chartLabels[]  = $month;
            $chartNews[]    = News::whereMonth('created_at', $date->month)->whereYear('created_at', $year)->count();
            $chartGallery[] = Gallery::whereMonth('created_at', $date->month)->whereYear('created_at', $year)->count();
            $chartJurusan[] = Jurusan::whereMonth('created_at', $date->month)->whereYear('created_at', $year)->count();
        }

        // Konten terbaru
        $latestNews    = News::latest()->take(5)->get();
        $latestGallery = Gallery::latest()->take(6)->get();

        return view('admin.dashboard', compact(
            'totalNews',
            'totalGallery',
            'totalJurusan',
            'users_count',
            'todayNews',
            'todayGallery',
            'todayJurusan',
            'monthNews',
            'monthGallery',
            'monthJurusan',
            'chartLabels',
            'chartNews',
            'chartGallery',
            'chartJurusan',
            'latestNews',
            'latestGallery'
        ));
    }

    /**
     * Analytics interaksi (likes, comments, shares) - bulan ini
     */
    public function analytics()
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // Summary bulan ini
        $stats = [
            'likes_this_month'    => Like::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'comments_this_month' => Comment::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
            'shares_this_month'   => Share::whereBetween('created_at', [$startOfMonth, $endOfMonth])->count(),
        ];

        // Data harian untuk bulan ini (untuk Chart.js)
        $labels       = [];
        $likesDaily   = [];
        $commentsDaily= [];
        $sharesDaily  = [];

        $period = new \DatePeriod($startOfMonth, new \DateInterval('P1D'), $endOfMonth->copy()->addDay());

        foreach ($period as $date) {
            $labels[]        = $date->format('d');
            $likesDaily[]    = Like::whereDate('created_at', $date->toDateString())->count();
            $commentsDaily[] = Comment::whereDate('created_at', $date->toDateString())->count();
            $sharesDaily[]   = Share::whereDate('created_at', $date->toDateString())->count();
        }

        return view('admin.analytics', [
            'stats'          => $stats,
            'labels'         => $labels,
            'likesDaily'     => $likesDaily,
            'commentsDaily'  => $commentsDaily,
            'sharesDaily'    => $sharesDaily,
        ]);
    }

    // =======================
    // User Management
    // =======================
    public function users()
    {
        $users = User::where('role', 'admin')->latest()->paginate(10);
        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => Hash::make($request->password),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin berhasil ditambahkan.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'password'  => ['nullable', 'confirmed', Rules\Password::defaults()],
            'is_active' => ['boolean'],
        ]);

        $data = [
            'name'      => $request->name,
            'email'     => $request->email,
            'is_active' => $request->has('is_active'),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin berhasil diperbarui.');
    }

    public function destroyUser(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Admin berhasil dihapus.');
    }
}
