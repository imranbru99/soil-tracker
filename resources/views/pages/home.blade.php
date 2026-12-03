@extends('layouts.app')
@section('title', 'Umberpost')
@section('meta_description', 'Umberpost keeps Soil Tracker on one screen so a agriculture team in Jakarta can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Agriculture</p>
<h1>Soil Tracker</h1>
<p>Umberpost keeps Soil Tracker on one screen so a agriculture team in Jakarta can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Umberpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Umberpost keeps</h2>
<p class="lede">These six books are the operating record for Soil Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Soil Tracker</h3><p>Field, Crop or herd, Field note, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Soil Tracker</h3><p>Account, Contact, Account note, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Umberpost</h3><p>Money record, Issued, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Person, Shift, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Soil Tracker</h3><p>Supplier, Pack quantity, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Umberpost</h3><p>Entry, Owner, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Umberpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@soil-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@soil-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
