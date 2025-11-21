<h1>Cadastrar Cliente</h1>
<form action ="?page=salvar-cliente" method="POST">
	<input type="hidden" name="acao" value="cadastrar">
	<div class ="mb-3">
	<label>Nome
		<input type="text" name="nome_cliente" class="form-control">
	</label>
	</div>

	<div class ="mb-3">
	<label>E-mail
		<input type="text" name="email_cliente" class="form-control">
	</label>
	</div>

	<div class ="mb-3">
	<label>Telefone
		<input type="text" name="telefone_cliente" class="form-control">
	</label>
	</div>

	<label>Endereço
		<div class ="mb-3">
		<input type="text" name="endereco_cliente" class="form-control">
	</label>
	</div>

	<label>Data de Nascimento
		<div class ="mb-3">
		<input type="date" name="dt_nasc_cliente" class="form-control">
	</label>
	</div>

	<label>CPF
		<div class ="mb-3">
		<input type="number" name="cpf_cliente" class="form-control">
	</label>
	</div>

	<div class="mb-3">
		<button type="submit" class="btn btn-primary">Enviar</button>
	</div>

</form>