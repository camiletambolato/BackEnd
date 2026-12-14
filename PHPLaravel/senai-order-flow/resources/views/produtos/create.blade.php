@extends('layouts.app')

@section('titulo', 'Novo Produto — SENAI Order Flow')

@section('conteudo')
<div class="card" style="max-width: 720px; margin: 0 auto;">
    <h2 style="margin-top: 0; color: #38bdf8;">Cadastrar Novo Produto Industrial</h2>

    @if ($errors->any())
        <div class="alerta-erro">
            <strong>Corrija os erros abaixo antes de continuar:</strong>
            <ul style="margin: 6px 0 0 18px;">
                @foreach ($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('produtos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label for="categoria_id">Categoria</label>
            <select name="categoria_id" id="categoria_id" class="form-control">
                <option value="">Selecione...</option>
                @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}" @selected(old('categoria_id') == $categoria->id)>
                        {{ $categoria->nome }}
                    </option>
                @endforeach
            </select>
            @error('categoria_id')
                <div class="erro-campo">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="sku">Código SKU (ex.: PRD-1042)</label>
            <input type="text" name="sku" id="sku" value="{{ old('sku') }}" class="form-control">
            @error('sku')
                <div class="erro-campo">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="nome">Nome do Produto</label>
            <input type="text" name="nome" id="nome" value="{{ old('nome') }}" class="form-control">
            @error('nome')
                <div class="erro-campo">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div class="form-group">
                <label for="preco">Preço Unitário (R$)</label>
                <input type="number" step="0.01" name="preco" id="preco" value="{{ old('preco') }}" class="form-control">
                @error('preco')
                    <div class="erro-campo">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="estoque">Estoque Inicial</label>
                <input type="number" name="estoque" id="estoque" value="{{ old('estoque', 0) }}" class="form-control">
                @error('estoque')
                    <div class="erro-campo">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="imagem">Foto do Produto (JPG, PNG, WEBP — máx. 2MB)</label>
            <input type="file" name="imagem" id="imagem" class="form-control">
            @error('imagem')
                <div class="erro-campo">{{ $message }}</div>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn">Salvar Produto</button>
            <a href="{{ route('produtos.index') }}" class="btn" style="background: #334155;">Voltar</a>
        </div>
    </form>
</div>
@endsection