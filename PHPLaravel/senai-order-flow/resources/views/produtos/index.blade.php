@extends('layouts.app')

@section('titulo', 'Produtos — SENAI Order Flow')

@section('conteudo')
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h2 style="margin: 0; color: #38bdf8;">Produtos Industriais</h2>
        <a href="{{ route('produtos.create') }}" class="btn">+ Novo Produto</a>
    </div>

    @if (session('sucesso'))
        <div class="alerta-sucesso">
            {{ session('sucesso') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Imagem</th>
                <th>SKU</th>
                <th>Nome</th>
                <th>Categoria</th>
                <th>Preço (R$)</th>
                <th>Estoque</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produtos as $produto)
                <tr>
                    <td>
                        @if ($produto->imagem)
                            <img src="{{ asset('storage/' . $produto->imagem) }}" alt="{{ $produto->nome }}" style="width: 48px; height: 48px; object-fit: cover; border-radius: 4px;">
                        @else
                            <span style="color: #64748b;">Sem imagem</span>
                        @endif
                    </td>
                    <td>{{ $produto->sku }}</td>
                    <td>{{ $produto->nome }}</td>
                    <td>{{ $produto->categoria->nome ?? '-' }}</td>
                    <td>R$ {{ number_format((float) $produto->preco, 2, ',', '.') }}</td>
                    <td>{{ $produto->estoque }}</td>
                    <td>
                        <a href="{{ route('produtos.edit', $produto) }}" class="btn">Editar</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #94a3b8;">
                        Nenhum produto cadastrado ainda.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 16px;">
        {{ $produtos->links() }}
    </div>
</div>
@endsection