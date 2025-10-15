@csrf
<div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:14px">
  <label>SKU<br><input class="input" name="sku" value="{{ old('sku', $product->sku ?? '') }}" required></label>
  <label>Nama<br><input class="input" name="name" value="{{ old('name', $product->name ?? '') }}" required></label>
  <label>Kategori<br><input class="input" name="category" value="{{ old('category', $product->category ?? '') }}"></label>
  <label>Harga (angka)<br><input class="input" type="number" name="price" value="{{ old('price', $product->price ?? 0) }}" min="0" required></label>
  <label>Stok<br><input class="input" type="number" name="stock" value="{{ old('stock', $product->stock ?? 0) }}" min="0" required></label>
  <label>Gambar<br><input class="input" type="file" name="image" accept="image/*"></label>
</div>
@if(!empty($product) && $product->image_path)
  <div style="margin-top:10px">
    <small class="badge">Gambar saat ini:</small><br>
    <img class="img-thumb" src="{{ asset('storage/'.$product->image_path) }}" alt="">
  </div>
@endif
<div style="margin-top:14px;display:flex;gap:10px">
  <button class="btn btn-primary" type="submit">{{ $submitLabel }}</button>
  <a class="btn" href="{{ route('products.index') }}">Batal</a>
</div>
@if ($errors->any())
  <div class="flash" style="background:#7f1d1d;border-color:#450a0a;color:#fecaca">Periksa input: {{ implode(', ', $errors->all()) }}</div>
@endif
<style>:root { --bg:#0f172a; --panel:#0b1220; --ink:#e2e8f0; --muted:#94a3b8; --accent:#f59e0b; --danger:#ef4444; --ring:#1f2937;}
body{background:#0f172a;color:var(--ink)}
.card{background:#0b1220;border:1px solid #1f2937;border-radius:16px;padding:20px}
a{color:inherit;text-decoration:none}
.btn{padding:10px 14px;border:1px solid #1f2937;border-radius:10px;display:inline-block}
.btn-primary{background:var(--accent);color:#111827;border-color:var(--accent)}
.btn-danger{background:var(--danger);color:white;border-color:var(--danger)}
.input{padding:10px 12px;border:1px solid #1f2937;border-radius:10px;background:#0b1220;color:var(--ink)}
.table{width:100%;border-collapse:collapse}
.table th,.table td{padding:12px;border-top:1px solid #1f2937}
.table thead th{position:sticky;top:0;background:#0b1220}
.img-thumb{width:44px;height:44px;object-fit:cover;border-radius:10px;border:1px solid #1f2937;background:#111827}
.badge{display:inline-block;padding:4px 8px;border-radius:999px;border:1px solid #1f2937;color:var(--muted)}
.flash{margin:0 0 12px 0;padding:10px 14px;border-radius:10px;border:1px solid #14532d;background:#064e3b;color:#d1fae5}
</style>
