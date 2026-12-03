@extends('layouts.app')
@section('title', 'Copperwest')
@section('meta_description', 'Open Copperwest when the desk in Shanghai needs Online Business handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Shanghai · Local business</p>
<h1>Online Business</h1>
<p>Open Copperwest when the desk in Shanghai needs Online Business handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Copperwest</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Copperwest keeps</h2>
<p class="lede">These six books are the operating record for Online Business. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Online Business</h3><p>Job title, Booked for, Due, Desk note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Online Business</h3><p>Account, Phone, City, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Copperwest</h3><p>Money record, Payer, Due, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Shanghai</h3><p>Person, Role title, Phone, Station</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Online Business</h3><p>Supplier, Item, Lead days, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Copperwest</h3><p>Entry, Happened, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Copperwest Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@online-business.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@online-business.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
