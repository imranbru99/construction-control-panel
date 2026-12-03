@extends('layouts.app')
@section('title', 'Quietyard')
@section('meta_description', 'Construction Control Panel is the operating desk Quietyard uses in Osaka for construction work: customers, stock, money, and the people on the site.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Construction</p>
<h1>Construction Control Panel</h1>
<p>Construction Control Panel is the operating desk Quietyard uses in Osaka for construction work: customers, stock, money, and the people on the site.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietyard keeps</h2>
<p class="lede">These six books are the operating record for Construction Control Panel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Control Panel</h3><p>Job code, Site, Cost to date, Report date</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Control Panel</h3><p>Account, Contact, Open balance, Credit ok</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietyard</h3><p>Payer, Tax, Receipt sent, Currency</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Role title, Active, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Control Panel</h3><p>Supplier SKU, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietyard</h3><p>Owner, Location, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@construction-control-panel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@construction-control-panel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
