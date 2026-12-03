@extends('layouts.app')
@section('title', 'Marrowforge')
@section('meta_description', 'Marrowforge\'s Employee Tracker Construction is the construction record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Construction</p>
<h1>Employee Tracker Construction</h1>
<p>Marrowforge\'s Employee Tracker Construction is the construction record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Marrowforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Marrowforge keeps</h2>
<p class="lede">These six books are the operating record for Employee Tracker Construction. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Employee Tracker Construction</h3><p>Job code, Site, Percent done, Quantity</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Employee Tracker Construction</h3><p>Account, Contact, City, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Marrowforge</h3><p>Payer, Net, Tax, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Role title, Phone, Active, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Employee Tracker Construction</h3><p>Item, Lead days, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Marrowforge</h3><p>File reference, Minutes, Extra note, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Marrowforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@employee-tracker-construction.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@employee-tracker-construction.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
