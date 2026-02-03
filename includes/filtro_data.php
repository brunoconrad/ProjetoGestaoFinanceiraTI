<style>

input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

input[type=date] {
    -moz-appearance:textfield;
}

</style>
      <div class="col-md-3">
          <form method="post">
        <label>Data Inicial</label>
        <input type="date" class="form-control" name="inputDataInicial" placeholder="Data" style="margin-bottom:10px;"/>
        <input type="submit" name="Selecionar_Data" class="btn btn-primary" value="Fitrar Data"/>
      </div>
      <div class="col-md-3">
        <label>Data Final</label>
        <input type="date" class="form-control" name="inputDataFinal" placeholder="Data"/>
      </div>
    </form>
