@extends('layouts.app')
@section('title', 'Cedargate')
@section('meta_description', 'Cedargate keeps Document Manager Legal on one screen so a professional services team in Colombo can see jobs, stock, and cash together.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Professional services</p>
<h1>Document Manager Legal</h1>
<p>Cedargate keeps Document Manager Legal on one screen so a professional services team in Colombo can see jobs, stock, and cash together.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedargate</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedargate keeps</h2>
<p class="lede">These six books are the operating record for Document Manager Legal. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Document Manager Legal</h3><p>Matter, Client, Amount, Window end</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Document Manager Legal</h3><p>Account, Contact, Reference, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedargate</h3><p>Money record, Net, Money state, Chase on</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Person, Hired, Hours this week, Overtime ok</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Document Manager Legal</h3><p>Supplier, Lead days, Ships from, Supply note</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedargate</h3><p>Entry, What happened, Severity, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedargate Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@document-manager-legal.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@document-manager-legal.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
