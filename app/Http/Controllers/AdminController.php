<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Route;
use Str;

class AdminController extends Controller
{

    public function dashboard()
    {
        Gate::authorize('isAdmin');

        return view("/dashboard");
    }
    public function users(Request $request)
{
    Gate::authorize('isAdmin');

    $req = Request::create('/api/users', 'GET');
    $req->headers->set('Accept', 'application/json');
    $req->setUserResolver(fn () => $request->user());

    $res = Route::dispatch($req);
    $users_api = json_decode($res->getContent(), true) ?? [];

    // Handle both flat arrays ([...]) and paginated responses (['data' => [...]])
    $items = $users_api['data'] ?? $users_api;
    $perPage = $users_api['per_page'] ?? 15;
    $currentPage = (int) ($users_api['current_page'] ?? $request->get('page', 1));
    $total = $users_api['total'] ?? count($items);

    $currentItems = isset($users_api['data'])
        ? $items
        : array_slice($items, ($currentPage - 1) * $perPage, $perPage);

    $users = new LengthAwarePaginator(
        $currentItems,
        $total,
        $perPage,
        $currentPage,
        [
            'path' => $request->url(),
            'query' => $request->query(),
        ]
    );

    return view('dashboard-users', compact('users'));
}

    public function editUser($name, $userId)
    {
        Gate::authorize('isAdmin');

        $user = User::where('name', $name)->where('id', $userId)
            ->firstOrFail();


        return view('edit-user', compact('user'));
    }

    public function updateUser(Request $request, $name, $userId)
    {
        Gate::authorize('isAdmin');

        $user = User::where('name', $name)
            ->where('id', $userId)
            ->firstOrFail();

        $request->validate([
            'edit_user_name' => 'required|string|max:255',
            'edit_user_email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'edit_user_type' => 'required|in:buyer,seller,admin',
        ]);

        $user->update([
            'name' => $request->edit_user_name,
            'email' => $request->edit_user_email,
            'userType' => $request->edit_user_type,
        ]);

        return redirect('/dashboard-users')
            ->with('success', 'User updated successfully');
    }

    public function toggle_user(Request $request, $userId)
    {
        Gate::authorize('isAdmin');

        $user = User::findOrFail($userId);

        $user->update([
            'status' => !$user->status,
        ]);

        return redirect()->back();
    }
    public function remove_user(User $user)
    {

        Gate::authorize('isAdmin');

        $user->update([
            'name' => 'Deleted User',
            'email' => 'deleted_' . $user->id . '_' . time() . '@deleted.local',
            'password' => bcrypt(Str::random(32))
        ]);

        $user->delete();

        return redirect()->back()->with('success', 'User deleted safely without affecting order records.');

    }

public function products(Request $request)
{
    Gate::authorize('isAdmin');

    $paginator = Product::with(['user' => function ($query) {
        $query->withTrashed();
    }])->paginate(5)->withQueryString();

    $items = collect($paginator->items())->map(function ($product) {
        $data = $product->toArray();
        $data['user'] = $data['user'] ?? ['name' => 'Unknown User'];
        return $data;
    })->all();

    $products = new LengthAwarePaginator(
        $items,
        $paginator->total(),
        $paginator->perPage(),
        $paginator->currentPage(),
        [
            'path' => $request->url(),
            'query' => $request->query(),
        ]
    );

    return view('dashboard-products', compact('products'));
}

    public function remove_product($id)
    {

        Gate::authorize('isAdmin');

        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->back()->with("success", "Product Removed Successfully");
    }

  public function sales(Request $request)
{
    Gate::authorize('isAdmin');

    $paginator = OrderItem::with([
        'product',
        'product.user' => fn ($query) => $query->withTrashed(),
    ])->latest()->paginate(5)->withQueryString();

    $items = collect($paginator->items())->map(function ($item) {
        $data = $item->toArray();

        $data['user'] = $data['product']['user'] ?? ['name' => 'Deleted Account'];
        $data['product'] = $data['product'] ?? ['name' => 'Deleted Product'];

        return $data;
    })->all();

    $sales = new LengthAwarePaginator(
        $items,
        $paginator->total(),
        $paginator->perPage(),
        $paginator->currentPage(),
        [
            'path' => $request->url(),
            'query' => $request->query(),
        ]
    );

    return view('dashboard-sales', compact('sales'));
}

}

