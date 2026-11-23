<form id="cartProducts" enctype="multipart/form-data" method="post">
    @csrf
    <div class="card-body">
        <div class="row">
            <div class="col-md-12">
                <div class="input-group">
                    <div class="input-group-prepend">
                        <span class="">
                            <select class="form-control">
                                <option value="sku">SKU</option>
                            </select>
                        </span>
                    </div>
                    <input type="text" name="name" data-for="" class="form-control searchProduct" id="prodName"
                        placeholder="Product SKU *">
                        <div class="input-group-append">
                        <span class="form-control searchProd"><i class="fas fa-search"></i></span>
                        </div>
                </div>
                <ul id="suggestionList" role="button" class="list-unstyled">
                </ul>
            </div>
        </div>

        <div class="mt-2" id="allItemList"></div>

    </div>
    <!-- /.card-body -->

    <div class="card-footer">
        <button type="submit" class="btn btn-primary" id="cartProductsForm">Proceed</button>
    </div>
</form>