<!DOCTYPE html>
<html>

<head>
    <title>Products - Mercy Crackers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            background: #f1f5f9;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        .dash {
            display: flex;
            min-height: 100vh;
            flex-direction: row;
        }

        .sidebar {
            width: 240px;
            background: #0d9488;
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex-shrink: 0;
            overflow-y: auto;
            position: relative;
            z-index: 100;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: 0;
                top: 0;
                height: 100vh;
                width: 250px;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
        }

        .sidebar-brand {
            color: #fff;
            font-size: clamp(12px, 2vw, 15px);
            font-weight: 600;
            padding: 0 0.5rem 1rem;
            border-bottom: 0.5px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 0.5rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: rgba(255, 255, 255, 0.75);
            font-size: clamp(11px, 1.5vw, 13px);
            text-decoration: none;
            transition: background 0.2s;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #fff;
        }

        .nav-item.active {
            background: rgba(255, 255, 255, 0.2);
            color: #fff;
        }

        .main {
            flex: 1;
            padding: clamp(1rem, 2vw, 1.5rem);
            overflow-x: auto;
        }

        @media (max-width: 768px) {
            .main {
                padding: clamp(0.75rem, 1.5vw, 1rem);
            }
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 10px;
        }

        .topbar-title {
            font-size: clamp(14px, 2vw, 16px);
            font-weight: 600;
            color: #1e293b;
        }

        .avatar {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: #0d9488;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 600;
            color: #fff;
        }

        .logout-btn {
            font-size: clamp(10px, 1.5vw, 12px);
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            background: #fff;
            color: #64748b;
            cursor: pointer;
            text-decoration: none;
        }

        .logout-btn:hover {
            background: #fee2e2;
            color: #dc2626;
        }

        .card {
            background: #fff;
            border-radius: 12px;
            border: 0.5px solid #e2e8f0;
            padding: clamp(0.75rem, 2vw, 1.2rem);
            overflow-x: auto;
        }

        .card-title {
            font-size: clamp(12px, 1.5vw, 14px);
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .add-btn {
            background: #0d9488;
            color: #fff;
            border: none;
            padding: clamp(6px, 1.5vw, 8px) clamp(12px, 2vw, 18px);
            border-radius: 8px;
            font-size: clamp(11px, 1.5vw, 13px);
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            white-space: nowrap;
        }

        .add-btn:hover {
            background: #0b7c70;
            color: #fff;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: clamp(11px, 1.3vw, 13px);
            min-width: 800px;
        }

        thead tr {
            background: #f8fafc;
        }

        th {
            padding: clamp(8px, 1.5vw, 10px) clamp(10px, 1.5vw, 14px);
            text-align: left;
            font-size: clamp(10px, 1.2vw, 11px);
            font-weight: 600;
            color: #94a3b8;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #e2e8f0;
            white-space: nowrap;
        }

        td {
            padding: clamp(8px, 1.5vw, 12px) clamp(10px, 1.5vw, 14px);
            color: #1e293b;
            border-bottom: 0.5px solid #f1f5f9;
            vertical-align: middle;
        }

        tr:last-child td {
            border-bottom: none;
        }

        tr:hover td {
            background: #f8fafc;
        }

        .badge {
            font-size: clamp(9px, 1.2vw, 10px);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 500;
            white-space: nowrap;
        }

        .b-active {
            background: #E1F5EE;
            color: #0F6E56;
        }

        .b-inactive {
            background: #FBEAF0;
            color: #D4537E;
        }

        .product-img {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
            background: #f1f5f9;
        }

        .action-btn {
            font-size: clamp(9px, 1.2vw, 11px);
            padding: 4px 8px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            white-space: nowrap;
        }

        .btn-edit {
            background: #E6F1FB;
            color: #185FA5;
        }

        .btn-delete {
            background: #FBEAF0;
            color: #D4537E;
        }

        .code-badge {
            font-family: monospace;
            font-size: clamp(9px, 1.2vw, 11px);
            background: #f1f5f9;
            color: #475569;
            padding: 3px 8px;
            border-radius: 5px;
            border: 0.5px solid #e2e8f0;
        }

        .price-actual {
            color: #94a3b8;
            text-decoration: line-through;
            font-size: clamp(11px, 1.3vw, 12px);
        }

        .price-final {
            color: #0d9488;
            font-weight: 600;
        }

        .discount-badge {
            background: #FFF7ED;
            color: #C2410C;
            font-size: clamp(9px, 1.2vw, 10px);
            padding: 2px 7px;
            border-radius: 20px;
            font-weight: 600;
            white-space: nowrap;
        }

        .unit-badge {
            background: #EFF6FF;
            color: #3B82F6;
            font-size: clamp(9px, 1.2vw, 10px);
            padding: 3px 8px;
            border-radius: 6px;
            font-weight: 500;
            white-space: nowrap;
        }

        .qty-text {
            font-weight: 600;
            color: #1e293b;
        }

        /* Preview thumb */
        .preview-thumb {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            object-fit: cover;
            cursor: pointer;
            transition: transform 0.2s;
        }

        .preview-thumb:hover {
            transform: scale(1.1);
        }

        /* MODAL */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 10px;
        }

        .modal-overlay.show {
            display: flex;
        }

        .modal-box {
            background: #fff;
            border-radius: 16px;
            padding: clamp(1rem, 2vw, 1.5rem);
            width: 100%;
            max-width: 560px;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal-title {
            font-size: clamp(13px, 1.5vw, 15px);
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 1.2rem;
        }

        label {
            font-size: clamp(11px, 1.5vw, 12px);
            font-weight: 500;
            color: #64748b;
            margin-bottom: 5px;
            display: block;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: clamp(7px, 1.5vw, 9px) clamp(10px, 1.5vw, 12px);
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-size: clamp(12px, 1.5vw, 13px);
            color: #1e293b;
            margin-bottom: 1rem;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: #0d9488;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
        }

        @media (max-width: 768px) {
            .form-row,
            .form-row-3 {
                grid-template-columns: 1fr;
            }
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 0.5rem;
            flex-wrap: wrap;
        }

        .cancel-btn {
            background: #f1f5f9;
            color: #64748b;
            border: none;
            padding: clamp(7px, 1.5vw, 8px) clamp(12px, 2vw, 18px);
            border-radius: 8px;
            font-size: clamp(11px, 1.5vw, 13px);
            cursor: pointer;
        }

        .save-btn {
            background: #0d9488;
            color: #fff;
            border: none;
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
        }

        /* Image preview lightbox */
        .lightbox {
            display: none;
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.75);
            z-index: 1999;
            align-items: center;
            justify-content: center;
        }
        .lightbox.show { display: flex; }
        .lightbox img {
            max-width: 90vw;
            max-height: 85vh;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }
        .lightbox-close {
            position: absolute;
            top: 20px; right: 24px;
            color: #fff;
            font-size: 28px;
            cursor: pointer;
            line-height: 1;
        }
    </style>
</head>

<body>
    <div class="dash">

        {{-- SIDEBAR --}}
        <div class="sidebar">
            <div class="sidebar-brand"><i class="fas fa-store me-2"></i> Mercy Crackers</div>
            <a href="{{ route('admin.dashboard') }}" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
            <a href="{{ route('admin.enquiries') }}" class="nav-item"><i class="fas fa-envelope"></i> Enquiries</a>
            <a href="{{ route('admin.products') }}" class="nav-item active"><i class="fas fa-box"></i> Products</a>
            <a href="{{ route('admin.orders') }}" class="nav-item"><i class="fas fa-shopping-cart"></i> Orders</a>
            <a href="{{ route('admin.users') }}" class="nav-item"><i class="fas fa-users"></i> Users</a>
            <a href="{{ route('admin.settings') }}" class="nav-item"><i class="fas fa-cog"></i> Settings</a>
        </div>

        {{-- MAIN --}}
        <div class="main">

            {{-- TOPBAR --}}
            <div class="topbar">
                <p class="topbar-title">Products</p>
                <div class="d-flex align-items-center gap-2">
                    <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>

            {{-- TABLE --}}
            <div class="card">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <p class="card-title mb-0">All Products ({{ $products->total() }})</p>
                    <a href="#" class="add-btn" onclick="document.getElementById('addModal').classList.add('show')">
                        <i class="fas fa-plus"></i> Add Product
                    </a>
                </div>

                @if(session('success'))
                    <div style="background:#E1F5EE; color:#0F6E56; padding:10px 14px; border-radius:8px; font-size:13px; margin-bottom:1rem;">
                        {{ session('success') }}
                    </div>
                @endif

                <table>
                    <thead>
                        <tr>
                            <th>CODE</th>
                            <th>PREVIEW</th>
                            <th>PRODUCT NAME</th>
                            <th>CATEGORY</th>
                            <th>ACTUAL PRICE</th>
                            <th>DISCOUNT</th>
                            <th>FINAL PRICE</th>
                            <th>UNIT</th>
                            <th>QTY</th>
                            <th>STATUS</th>
                            <th>ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td><span class="code-badge">{{ $product->code ?? '-' }}</span></td>
                                <td>
                                    @if($product->image)
                                        <img src="{{ asset('images/products/' . $product->image) }}"
                                             class="preview-thumb"
                                             alt="{{ $product->name }}"
                                             onclick="openLightbox('{{ asset('images/products/' . $product->image) }}')">
                                    @else
                                        <div class="product-img d-flex align-items-center justify-content-center" style="background:#f1f5f9;">
                                            <i class="fas fa-box" style="color:#94a3b8;"></i>
                                        </div>
                                    @endif
                                </td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->category ?? '-' }}</td>
                                <td>
                                    @if($product->old_price)
                                        <span class="price-actual">₹{{ number_format($product->old_price, 2) }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($product->discount)
                                        <span class="discount-badge">{{ number_format($product->discount, 0) }}% OFF</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><span class="price-final">₹{{ number_format($product->price, 2) }}</span></td>
                                <td><span class="unit-badge">{{ $product->unit ?? '-' }}</span></td>
                                <td><span class="qty-text">{{ $product->qty ?? '-' }}</span></td>
                                <td>
                                    <span class="badge {{ $product->status == 'active' ? 'b-active' : 'b-inactive' }}">
                                        {{ ucfirst($product->status ?? 'active') }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="action-btn btn-edit" data-product="{{ base64_encode(json_encode($product)) }}" onclick="openEditModal(this)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product->id) }}"
                                              onsubmit="return confirm('Delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn btn-delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" style="text-align:center; color:#94a3b8; padding:2rem;">No products found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-3">{{ $products->links() }}</div>
            </div>
        </div>
    </div>

    {{-- ADD PRODUCT MODAL --}}
    <div class="modal-overlay" id="addModal">
        <div class="modal-box">
            <p class="modal-title"><i class="fas fa-plus me-2"></i>Add New Product</p>
            <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
                @csrf
    
                <div class="form-row">
                    <div>
                        <label>Product Code</label>
                        <input type="text" name="code" placeholder="e.g. AYN-001">
                    </div>
                    <div>
                        <label>Product Name</label>
                        <input type="text" name="name" placeholder="e.g. Aerial Shot 10 Round" required>
                    </div>
                </div>
    
                <label>Category</label>
                <select name="category">
                    <option value="">Select Category</option>
                    <option>One Sound Crackers</option>
                    <option>Flower Pots</option>
                    <option>Ground Chakkars</option>
                    <option>Special Fancy Series</option>
                    <option>Rockets</option>
                    <option>Bombs</option>
                    <option>Bijili Crackers</option>
                    <option>Twinkling Stars</option>
                    <option>Peacock Series</option>
                    <option>Fancy Fountain and Multicolor Shower</option>
                    <option>Set Out (Festival Special Series)</option>
                    <option>Fancy Sky Shots</option>
                    <option>Multicolor Fancy Sky Shots (Off-Branded)</option>
                    <option>Fancy Multicolor Shots (Branded)</option>
                    <option>Garland &amp; Paper Bombs</option>
                    <option>Sparklers 7cm</option>
                    <option>Sparklers 10cm</option>
                    <option>Sparklers 12cm</option>
                    <option>Sparklers 15cm</option>
                    <option>Sparklers 30cm</option>
                    <option>Sparklers 50cm</option>
                </select>
    
                <div class="form-row-3">
                    <div>
                        <label>Actual Price (₹)</label>
                        <input type="number" name="actual_price" id="actualPrice"
                               placeholder="e.g. 300" step="0.01" oninput="calcFinal()">
                    </div>
                    <div>
                        <label>Discount (%)</label>
                        <input type="number" name="discount" id="discountAmt"
                               placeholder="e.g. 10" step="1" oninput="calcFinal()">
                    </div>
                    <div>
                        <label>Final Price (₹)</label>
                        <input type="number" name="price" id="finalPrice"
                               placeholder="Auto" step="0.01" required>
                    </div>
                </div>
    
                <div class="form-row">
                    <div>
                        <label>Unit</label>
                        <select name="per">
                            <option value="">Select Unit</option>
                            <option value="1 Box">1 Box</option>
                            <option value="1 Pkt">1 Pkt</option>
                            <option value="1 Piece">1 Piece</option>
                            <option value="1 Set">1 Set</option>
                            <option value="1 Roll">1 Roll</option>
                            <option value="1 Bundle">1 Bundle</option>
                            <option value="1 Dozen">1 Dozen</option>
                            <option value="1 Bag">1 Bag</option>
                        </select>
                    </div>
                    <div>
                        <label>Quantity (Qty)</label>
                        <input type="number" name="qty" placeholder="e.g. 10" min="0">
                    </div>
                </div>
    
                <label>Product Image (Preview)</label>
                <input type="file" name="image" accept="image/*" onchange="previewImg(this)">
                <div id="imgPreviewWrap" style="display:none; margin-bottom:1rem;">
                    <img id="imgPreview" src="" alt="Preview"
                         style="width:80px; height:80px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0;">
                </div>
    
                <div class="modal-footer">
                    <button type="button" class="cancel-btn"
                        onclick="document.getElementById('addModal').classList.remove('show')">Cancel</button>
                    <button type="submit" class="save-btn">Save Product</button>
                </div>
            </form>
        </div>
    </div>

    {{-- EDIT PRODUCT MODAL --}}
    <div class="modal-overlay" id="editModal">
        <div class="modal-box">
            <p class="modal-title"><i class="fas fa-edit me-2"></i>Edit Product</p>
            <form method="POST" id="editForm" enctype="multipart/form-data">
                @csrf
                @method('PUT')
    
                <div class="form-row">
                    <div>
                        <label>Product Code</label>
                        <input type="text" name="code" id="edit_code" placeholder="e.g. AYN-001">
                    </div>
                    <div>
                        <label>Product Name</label>
                        <input type="text" name="name" id="edit_name" placeholder="e.g. Aerial Shot 10 Round" required>
                    </div>
                </div>
    
                <label>Category</label>
                <select name="category" id="edit_category">
                    <option value="">Select Category</option>
                    <option>One Sound Crackers</option>
                    <option>Flower Pots</option>
                    <option>Ground Chakkars</option>
                    <option>Special Fancy Series</option>
                    <option>Rockets</option>
                    <option>Bombs</option>
                    <option>Bijili Crackers</option>
                    <option>Twinkling Stars</option>
                    <option>Peacock Series</option>
                    <option>Fancy Fountain and Multicolor Shower</option>
                    <option>Set Out (Festival Special Series)</option>
                    <option>Fancy Sky Shots</option>
                    <option>Multicolor Fancy Sky Shots (Off-Branded)</option>
                    <option>Fancy Multicolor Shots (Branded)</option>
                    <option>Garland &amp; Paper Bombs</option>
                    <option>Sparklers 7cm</option>
                    <option>Sparklers 10cm</option>
                    <option>Sparklers 12cm</option>
                    <option>Sparklers 15cm</option>
                    <option>Sparklers 30cm</option>
                    <option>Sparklers 50cm</option>
                </select>
    
                <div class="form-row-3">
                    <div>
                        <label>Actual Price (₹)</label>
                        <input type="number" name="actual_price" id="edit_actualPrice"
                               placeholder="e.g. 300" step="0.01" oninput="editCalcFinal()">
                    </div>
                    <div>
                        <label>Discount (%)</label>
                        <input type="number" name="discount" id="edit_discountAmt"
                               placeholder="e.g. 10" step="1" oninput="editCalcFinal()">
                    </div>
                    <div>
                        <label>Final Price (₹)</label>
                        <input type="number" name="price" id="edit_finalPrice"
                               placeholder="Auto" step="0.01" required>
                    </div>
                </div>
    
                <div class="form-row">
                    <div>
                        <label>Unit</label>
                        <select name="per" id="edit_per">
                            <option value="">Select Unit</option>
                            <option value="1 Box">1 Box</option>
                            <option value="1 Pkt">1 Pkt</option>
                            <option value="1 Piece">1 Piece</option>
                            <option value="1 Set">1 Set</option>
                            <option value="1 Roll">1 Roll</option>
                            <option value="1 Bundle">1 Bundle</option>
                            <option value="1 Dozen">1 Dozen</option>
                            <option value="1 Bag">1 Bag</option>
                        </select>
                    </div>
                    <div>
                        <label>Quantity (Qty)</label>
                        <input type="number" name="qty" id="edit_qty" placeholder="e.g. 10" min="0">
                    </div>
                </div>
    
                <label>Product Image (Preview)</label>
                <input type="file" name="image" accept="image/*" onchange="editPreviewImg(this)">
                <div id="edit_imgPreviewWrap" style="margin-bottom:1rem;">
                    <img id="edit_imgPreview" src="" alt="Preview"
                         style="width:80px; height:80px; object-fit:cover; border-radius:10px; border:1px solid #e2e8f0; display:none;">
                </div>
    
                <div class="modal-footer">
                    <button type="button" class="cancel-btn"
                        onclick="document.getElementById('editModal').classList.remove('show')">Cancel</button>
                    <button type="submit" class="save-btn">Update Product</button>
                </div>
            </form>
        </div>
    </div>

    {{-- LIGHTBOX --}}
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <span class="lightbox-close" onclick="closeLightbox()">&times;</span>
        <img id="lightboxImg" src="" alt="Product Preview">
    </div>

    <script>
        // Actual Price - Discount = Final Price auto-calculate
        function calcFinal() {
            const actual   = parseFloat(document.getElementById('actualPrice').value) || 0;
            const discountPercent = parseFloat(document.getElementById('discountAmt').value) || 0;
            if (actual > 0) {
                const discountAmt = actual * (discountPercent / 100);
                document.getElementById('finalPrice').value = Math.max(0, actual - discountAmt).toFixed(2);
            }
        }
    
        // Image preview before upload
        function previewImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('imgPreview').src = e.target.result;
                    document.getElementById('imgPreviewWrap').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        // --- Edit Modal Functions ---
        function editCalcFinal() {
            const actual   = parseFloat(document.getElementById('edit_actualPrice').value) || 0;
            const discountPercent = parseFloat(document.getElementById('edit_discountAmt').value) || 0;
            if (actual > 0) {
                const discountAmt = actual * (discountPercent / 100);
                document.getElementById('edit_finalPrice').value = Math.max(0, actual - discountAmt).toFixed(2);
            }
        }

        function editPreviewImg(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('edit_imgPreview').src = e.target.result;
                    document.getElementById('edit_imgPreview').style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function openEditModal(btn) {
            let productStr = atob(btn.dataset.product);
            let product = JSON.parse(productStr);
            
            // Set form action dynamically
            document.getElementById('editForm').action = '/admin/products/' + product.id;
            
            // Populate fields
            document.getElementById('edit_code').value = product.code || '';
            document.getElementById('edit_name').value = product.name || '';
            document.getElementById('edit_category').value = product.category || '';
            document.getElementById('edit_actualPrice').value = product.old_price || '';
            
            // Calculate discount if old_price is set, otherwise default to empty or difference
            let discount = '';
            let oldp = parseFloat(product.old_price) || 0;
            let p    = parseFloat(product.price) || 0;
            if (oldp > 0 && p > 0) {
                discount = Math.round(((oldp - p) / oldp) * 100);
            }
            document.getElementById('edit_discountAmt').value = discount;
            document.getElementById('edit_finalPrice').value = product.price || '';
            document.getElementById('edit_per').value = product.per || '';
            document.getElementById('edit_qty').value = product.qty || '';
            
            // Handle image preview
            let imgPreview = document.getElementById('edit_imgPreview');
            if (product.image) {
                imgPreview.src = '{{ asset("images/products/") }}/' + product.image;
                imgPreview.style.display = 'block';
            } else {
                imgPreview.style.display = 'none';
            }
            
            document.getElementById('editModal').classList.add('show');
        }

        // Lightbox
        function openLightbox(src) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightbox').classList.add('show');
        }
        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('show');
        }
    </script>

</body>

</html>