@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
<div class="page-pretitle">
    Overview
</div>
@endsection

@section('content')
<div class="row row-deck row-cards">
    <div class="col-sm-6 col-lg-3">
        <x-card class="card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-primary text-white avatar">
                            <!-- Download SVG icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M9 7m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" /><path d="M3 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /><path d="M16 3.13a4 4 0 0 1 0 7.75" /><path d="M21 21v-2a4 4 0 0 0 -3 -3.85" /></svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium">
                            132 Users
                        </div>
                        <div class="text-secondary">
                            12 active today
                        </div>
                    </div>
                </div>
            </div>
        </x-card>
    </div>
    
    <div class="col-sm-6 col-lg-3">
        <x-card class="card-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-auto">
                        <span class="bg-green text-white avatar">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 21l-8 -4.5v-9l8 -4.5l8 4.5v4.5" /><path d="M12 12l8 -4.5" /><path d="M12 12v9" /><path d="M12 12l-8 -4.5" /><path d="M16 19h6" /><path d="M19 16v6" /></svg>
                        </span>
                    </div>
                    <div class="col">
                        <div class="font-weight-medium">
                            78 Orders
                        </div>
                        <div class="text-secondary">
                            32 shipped
                        </div>
                    </div>
                </div>
            </div>
        </x-card>
    </div>
</div>

<div class="row row-cards mt-3">
    <div class="col-12">
        <x-card header="Recent Users">
            <x-table>
                <x-slot name="head">
                    <th>Name</th>
                    <th>Title</th>
                    <th>Email</th>
                    <th>Role</th>
                </x-slot>
                <tr>
                    <td>Paweł Kuna</td>
                    <td class="text-secondary">UI Designer</td>
                    <td class="text-secondary">pawel@example.com</td>
                    <td class="text-secondary">User</td>
                </tr>
                <tr>
                    <td>Jeffie Lewzey</td>
                    <td class="text-secondary">Chemical Engineer</td>
                    <td class="text-secondary">jeffie@example.com</td>
                    <td class="text-secondary">Admin</td>
                </tr>
            </x-table>
        </x-card>
    </div>
</div>
@endsection
