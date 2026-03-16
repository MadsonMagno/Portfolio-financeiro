@extends('backend.layouts.app')

@section('title', app_name() . ' | ' . __('labels.backend.access.users.management'))

@section('breadcrumb-links')
    @include('backend.auth.user.includes.breadcrumb-links')
@endsection

@section('content')

<div class="ibox">
    <div class="ibox-title">
        <div class="row">
            <div class="col-sm-4">
                <h4 class="card-title mb-0">
                <form method="POST" action="{{route('admin.auth.user.find')}}" id="find_form">
                        @csrf
                        <input type="name" class="form-control" name="name">

                    </form>
                    {{-- {{ __('labels.backend.access.users.management') }} <small class="text-muted">{{ __('labels.backend.access.users.active') }}</small> --}}
                </h4>
            </div><!--col-->
            <div class="col-sm-1">
                <input type="submit" form="find_form" class="btn btn-primary" value="Localizar" style="margin-top: 5px;">
            </div>

            <div class="col-sm-7">



                @include('backend.auth.user.includes.header-buttons')
            </div><!--col-->
        </div><!--row-->
    </div>



    <div class="ibox-content">


        <div class="row mt-4">
            <div class="col">
                <div class="">
                    <table class="table" id="example_user">
                        <thead>
                        <tr>
                            <th>@lang('labels.backend.access.users.table.first_name')</th>
                            <th>@lang('labels.backend.access.users.table.last_name')</th>
                            <th>@lang('labels.backend.access.users.table.email')</th>
                            <th>@lang('labels.backend.access.users.table.confirmed')</th>
                            <th>@lang('labels.backend.access.users.table.roles')</th>
                            {{-- <th>@lang('labels.backend.access.users.table.other_permissions')</th> --}}
                            {{-- <th>@lang('labels.backend.access.users.table.social')</th> --}}
                            {{-- <th>@lang('labels.backend.access.users.table.last_updated')</th> --}}
                            <th>@lang('labels.general.actions')</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{ $user->first_name }}</td>
                                <td>{{ $user->last_name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>@include('backend.auth.user.includes.confirm', ['user' => $user])</td>
                                <td>{{ $user->roles_label }}</td>
                                {{-- <td>{{ $user->permissions_label }}</td> --}}
                                {{-- <td>@include('backend.auth.user.includes.social-buttons', ['user' => $user])</td> --}}
                                {{-- <td>{{ $user->updated_at->diffForHumans() }}</td> --}}
                                <td class="btn-td">@include('backend.auth.user.includes.actions', ['user' => $user])</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div><!--col-->
        </div><!--row-->
        <div class="row">
            <div class="col-7">
                <div class="float-left">
                    {!! $users->total() !!} {{ trans_choice('labels.backend.access.users.table.total', $users->total()) }}
                </div>
            </div><!--col-->

            <div class="col-5">
                <div class="float-right">
                    {!! $users->render() !!}
                </div>
            </div><!--col-->
        </div><!--row-->
    </div><!--card-body-->
</div><!--card-->
@endsection
