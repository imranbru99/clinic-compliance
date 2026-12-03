@extends('layouts.app')
@section('title', 'Yarrowyard')
@section('meta_description', 'Clinic Compliance at Yarrowyard is how a Istanbul clinic opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Healthcare</p>
<h1>Clinic Compliance</h1>
<p>Clinic Compliance at Yarrowyard is how a Istanbul clinic opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Yarrowyard</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Yarrowyard keeps</h2>
<p class="lede">These six books are the operating record for Clinic Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Compliance</h3><p>Control, Rule reference, Next due, Findings</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Compliance</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Yarrowyard</h3><p>Reference, Receipt sent, Late fee, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Skill, Overtime ok, Badge, Emergency contact</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Compliance</h3><p>Supplier SKU, Last cost, Lead days, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Yarrowyard</h3><p>Location, What happened, Witness, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Yarrowyard Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
