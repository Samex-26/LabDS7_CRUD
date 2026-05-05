<div class="row padding-1 p-1">
    <div class="col-md-12">
        
        <div class="form-group mb-2">
            <label for="description" class="form-label">description</label>
            <input type="text" name="description" class="form-control" value="{{ $product->description ?? '' }}" placeholder="Ej: Laptop HP">
        </div>

        <div class="form-group mb-2">
            <label for="price" class="form-label">price</label>
            <input type="number" step="0.01" name="price" class="form-control" value="{{ $product->price ?? '' }}" placeholder="0.00">
        </div>

        <div class="form-group mb-2">
            <label for="stock" class="form-label">stock</label>
            <input type="number" name="stock" class="form-control" value="{{ $product->stock ?? '' }}" placeholder="Cantidad">
        </div>

    </div>
    <div class="col-md-12 mt-3">
        <button type="submit" class="btn btn-primary">Guardar Producto</button>
    </div>
</div>