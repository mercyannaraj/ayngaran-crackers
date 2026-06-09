<?php
namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Enquiry;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    // Login Page
    public function loginPage()
    {
        if (Auth::check() && Auth::user()->usertype == 'admin') {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    // Login Post
    public function loginPost(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            if (Auth::user()->usertype == 'admin') {
                return redirect()->route('admin.dashboard');
            }
            Auth::logout();
            return back()->with('error', 'You are not an admin!');
        }
        return back()->with('error', 'Invalid email or password!');
    }

    // Logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('admin.login');
    }

    // Dashboard
    public function dashboard()
    {
        $totalEnquiries   = Enquiry::count();
        $totalUsers       = User::count();
        $pendingEnquiries = Enquiry::where('status', 'pending')->count();
        $recentEnquiries  = Enquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalEnquiries',
            'totalUsers',
            'pendingEnquiries',
            'recentEnquiries'
        ));
    }

    // Enquiries
    public function enquiries()
    {
        $enquiries = Enquiry::latest()->paginate(10);
        return view('admin.enquiries', compact('enquiries'));
    }

    // Products
    public function products()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.products', compact('products'));
    }

    // Product Store
    public function productStore(Request $request)
    {
        $request->validate([
            'code'         => 'nullable|string',
            'name'         => 'required|string',
            'category'     => 'nullable|string',
            'actual_price' => 'nullable|numeric',
            'discount'     => 'nullable|numeric',
            'price'        => 'required|numeric',
            'per'          => 'nullable|string',
            'image'        => 'nullable|image|max:2048',
        ]);

        $product            = new Product();
        $product->code      = $request->code;
        $product->name      = $request->name;
        $product->category  = $request->category ?? '';
        $product->old_price = $request->actual_price;
        $product->price     = $request->price;
        $product->per = $request->per ?? '1 Box';
        $product->is_active = true;

        if ($request->hasFile('image')) {
            $file        = $request->file('image');
            $filename    = time() . '_' . $file->getClientOriginalName();
            $destination = public_path('images/products');

            // Folder இல்லன்னா auto-create பண்ணு
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $product->image = $filename;
        }

        $product->save();

        return back()->with('success', 'Product added successfully!');
    }

    // Product Update
    public function productUpdate(Request $request, $id)
    {
        $request->validate([
            'code'         => 'nullable|string',
            'name'         => 'required|string',
            'category'     => 'nullable|string',
            'actual_price' => 'nullable|numeric',
            'discount'     => 'nullable|numeric',
            'price'        => 'required|numeric',
            'per'          => 'nullable|string',
            'qty'          => 'nullable|numeric',
            'image'        => 'nullable|image|max:2048',
        ]);

        $product            = Product::findOrFail($id);
        $product->code      = $request->code;
        $product->name      = $request->name;
        $product->category  = $request->category ?? '';
        $product->old_price = $request->actual_price;
        $product->price     = $request->price;
        $product->per       = $request->per;

        if ($request->hasFile('image')) {
            $file        = $request->file('image');
            $filename    = time() . '_' . $file->getClientOriginalName();
            $destination = public_path('images/products');

            // Folder இல்லன்னா auto-create பண்ணு
            if (!file_exists($destination)) {
                mkdir($destination, 0755, true);
            }

            $file->move($destination, $filename);
            $product->image = $filename;
        }

        $product->save();

        return back()->with('success', 'Product updated successfully!');
    }

    // Product Destroy
    public function productDestroy($id)
    {
        Product::findOrFail($id)->delete();
        return back()->with('success', 'Product deleted!');
    }

    // Users
    public function users()
    {
        $users = User::latest()->paginate(10);
        return view('admin.users', compact('users'));
    }

    // Settings
    public function settings()
    {
        return view('admin.settings');
    }

    // Orders
    public function orders()
    {
        $orders = \App\Models\Order::latest()->paginate(10);
        return view('admin.orders', compact('orders'));
    }

    public function orderShow($id)
    {
        $order = \App\Models\Order::with('items')->findOrFail($id);
        return view('admin.order_show', compact('order'));
    }

    public function orderUpdate(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,completed,cancelled'
        ]);

        $order = \App\Models\Order::findOrFail($id);
        $order->status = $request->status;
        $order->save();

        return back()->with('success', 'Order status updated successfully.');
    }

    public function orderDestroy($id)
    {
        \App\Models\Order::findOrFail($id)->delete();
        return redirect()->route('admin.orders')->with('success', 'Order deleted successfully.');
    }
}