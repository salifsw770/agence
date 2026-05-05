@extends('admin.admin')
@section('title',
$propriete->exists ? 'Edit un bien' : 'Creer un bien')
@section('content')
<h1>@yield('title')</h1>
    <form class="vstack gap-2" action="{{route($propriete->exists ? 'admin.propriete.update' : 'admin.propriete.store')}}" method="post">
        @csrf
        @method($propriete->exists ? 'put' : 'post')
        <div class="row">
            @include('shared.input',['class'=>'col',
'name'=>'titre','value'=>$propriete->titre])
            <div class="col row">
                @include('shared.input',['class'=>'col',
'name'=>'superficie','value'=>$propriete->superficie])
                @include('shared.input',['class'=>'col',
'name'=>'prix','value'=>$propriete->prix])
            </div>
        </div>
            @include('shared.input',['type'=>'textarea',
'name'=>'description','value'=>$propriete->description])
            <div class="row">
                @include('shared.input',['class'=>'col',
'name'=>'piece','value'=>$propriete->piece])
                @include('shared.input',['class'=>'col',
'name'=>'chambre','value'=>$propriete->chambre])
                @include('shared.input',['class'=>'col',
'name'=>'etage','value'=>$propriete->etage])
            </div>
        <div class="row">
            @include('shared.input',['class'=>'col',
'name'=>'ville','value'=>$propriete->ville])
            @include('shared.input',['class'=>'col',
'name'=>'adresse','value'=>$propriete->adresse])
            @include('shared.input',['label'=>'Code Postal','class'=>'col',
'name'=>'code_postal','value'=>$propriete->code_postal])
        </div>
        @include('shared.checkbox',['label'=>'Vendu',
'name'=>'vendu','value'=>$propriete->vendu])
        <div>
            <button class="btn btn-primary mt-2">
                @if($propriete->exists)
                    Modifier
                @else
                    Creer
                @endif
            </button>
        </div>
    </form>
@endsection
