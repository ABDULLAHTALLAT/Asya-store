<input name="name_ar" value="{{ $p->name_ar }}" placeholder="اسم المنتج" required>
<input name="name_en" value="{{ $p->name_en }}" placeholder="الاسم بالإنجليزي">
<input name="price" type="number" step="0.01" value="{{ $p->price }}" placeholder="السعر" required>
<input name="old_price" type="number" step="0.01" value="{{ $p->old_price }}" placeholder="السعر قبل الخصم">
<input name="fabric" value="{{ $p->fabric }}" placeholder="الخامة">
<input name="sizes" value="{{ $p->sizes }}" placeholder="المقاسات">
<input name="colors" value="{{ $p->colors }}" placeholder="الألوان">
<input name="stock" type="number" min="0" value="{{ $p->stock }}" placeholder="الكمية المتاحة">
<textarea name="description_ar" placeholder="الوصف">{{ $p->description_ar }}</textarea>
<textarea name="description_en" placeholder="Description">{{ $p->description_en }}</textarea>
<label>صور المنتج (لحد ٦)<input type="file" name="images[]" accept="image/*" multiple></label>
<label><input type="checkbox" name="is_best_seller" value="1" @checked($p->is_best_seller)> الأكثر مبيعا</label>
<button>حفظ</button>
