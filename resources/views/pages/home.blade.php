@extends('layouts.app')
@section('title', 'Atlasdock')
@section('meta_description', 'Open Atlasdock when the warehouse in Warsaw needs Wholesale Form Builder handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Warsaw · Wholesale</p>
<h1>Wholesale Form Builder</h1>
<p>Open Atlasdock when the warehouse in Warsaw needs Wholesale Form Builder handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Atlasdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Atlasdock keeps</h2>
<p class="lede">These six books are the operating record for Wholesale Form Builder. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale Form Builder</h3><p>Order number, Account, Channel, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale Form Builder</h3><p>Account, Contact, Channel, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Atlasdock</h3><p>Currency, Late fee, Issued, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Warsaw</h3><p>Station, Overtime ok, Emergency contact, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale Form Builder</h3><p>Supplier SKU, Preferred, Supplier contact, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Atlasdock</h3><p>Owner, Location, Follow up, Closed</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Atlasdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-form-builder.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-form-builder.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
