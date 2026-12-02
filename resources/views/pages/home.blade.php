@extends('layouts.app')
@section('title', 'Primelane')
@section('meta_description', 'Promotion Manager is the operating desk Primelane uses in Madrid for retail work: customers, stock, money, and the people on the shop.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Madrid · Retail</p>
<h1>Promotion Manager</h1>
<p>Promotion Manager is the operating desk Primelane uses in Madrid for retail work: customers, stock, money, and the people on the shop.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primelane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primelane keeps</h2>
<p class="lede">These six books are the operating record for Promotion Manager. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Promotion Manager</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Promotion Manager</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primelane</h3><p>Money record, Payer, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Madrid</h3><p>Person, Role title, Phone, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Promotion Manager</h3><p>Supplier, Item, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primelane</h3><p>Entry, Happened, What happened, Cost impact</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primelane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@promotion-manager.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@promotion-manager.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
