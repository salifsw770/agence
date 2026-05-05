@extends('admin.admin')
@section('title','Tous les biens')
@section('content')

<div class="d-flex justify-content-between align-items-center">
 <h1>@yield('title')</h1>
    <a href="{{route('admin.propriete.create')}}" class="btn btn-primary">Ajouter Un Bien</a>
</div>
    <table class="table table-striped">
        <thead>
        <tr>
            <th>Titre</th>
            <th>Surface</th>
            <th>Prix</th>
            <th>Ville</th>
            <th class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($proprietes as $propriete)
        <tr>
            <td>{{$propriete->titre}}</td>
            <td>{{$propriete->surface}} m²</td>
            <td>{{number_format($propriete->prix,thousands_separator: ' ')}}</td>
            <td>{{$propriete->ville}}</td>
            <td>

            </td>
        </tr>
        @endforeach
        </tbody>
    </table>




@endsection
