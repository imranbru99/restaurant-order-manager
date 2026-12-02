@extends('layouts.app')
@section('title', 'Elmworks')
@section('meta_description', 'Restaurant Order Manager is the operating desk Elmworks uses in Osaka for restaurant work: customers, stock, money, and the people on the kitchen.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Restaurant</p>
<h1>Restaurant Order Manager</h1>
<p>Restaurant Order Manager is the operating desk Elmworks uses in Osaka for restaurant work: customers, stock, money, and the people on the kitchen.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Elmworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Elmworks keeps</h2>
<p class="lede">These six books are the operating record for Restaurant Order Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Restaurant Order Manager</h3><p>Ticket, Table, Covers, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Restaurant Order Manager</h3><p>Guest, Favourite dish, Usual covers, House account</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Elmworks</h3><p>Money record, Issued, Method, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Person, Hourly rate, Phone, Hired</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Restaurant Order Manager</h3><p>Supplier, Pack quantity, Lead days, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Elmworks</h3><p>Entry, Owner, Closed, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Elmworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@restaurant-order-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@restaurant-order-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
