@extends('layouts.store')

{{--
  Dermafis landing page — follows the Brand Book customer journey:
  ভয় (hero + symptoms) → জানা / বিজ্ঞান (facts) → ভরসা / প্রকৃতি (solution, certificates, real people) → নির্ভয় / এখনই (offer + order).
  Everything the JS relies on (ids, data-* attributes, .yt, .fld, .msg, data-section keys) is unchanged.
--}}

@php
  $price = (float) $package->price;
  $delivery = (float) setting('delivery.charge', 0);
  $total = $price + $delivery;
  $regular = (float) ($package->regular_price ?? $product->regular_price);
  $img = $product->imageUrl() ?: asset('images/hh/combo.webp');
  $phone = (string) setting('store.phone');
  $tel = preg_replace('/[^\d+]/', '', $phone);
  $wa = preg_replace('/\D/', '', (string) setting('store.whatsapp'));
  $messenger = (string) setting('store.messenger_url');
  $money = fn ($n) => '৳ '.number_format((float) $n, 2);
  $mark = asset('images/dermafis-mark.svg');
  $yt = ['lQCJ1CFmtpY', 'mPU4hhvIBnk', 'sN00O873pys', 'wdxkeq0lYmM', 'Q1_7VwlMXcQ', 'caxQchGIop4', 'DX5xse-KZA8', 'ezxMXv4qs2k'];
  $symptoms = [
    ['problem1.webp', 'শুকনো, সাদা চামড়ার স্তর'],
    ['problem2.webp', 'থামতে না চাওয়া চুলকানি'],
    ['problem3.webp', 'খুশকির মতো ফ্লেক পড়া'],
    ['problem4.webp', 'ত্বক লালচে বা শক্ত হওয়া'],
  ];
  // Brand Book ch.6.2: myths to break
  $facts = [
    ['এটা সাধারণ খুশকি, এমনিই সেরে যাবে।', 'ফাঙ্গাস খুশকির মতো দেখায়, কিন্তু চুপচাপ বাড়ে আর ছড়ায়।'],
    ['Shampoo বদলালেই ঠিক হবে।', 'Shampoo কিছুদিন কমায়, মূল কারণ থেকে যায়, তাই ফিরে আসে।'],
    ['অপরিষ্কার মানুষেরই এটা হয়।', 'ঘাম, গরম, ভেজা চুলে মাথা ঢাকা থেকে যে কারও হতে পারে।'],
    ['যেকোনো মলম লাগালেই চলবে।', 'কিছু মলমে steroid থাকে, যা ফাঙ্গাস লুকিয়ে আরও বাড়াতে পারে।'],
  ];
  // Brand Book ch.3.2: proofs behind the USP  [icon, title, text]
  $icons = [
    'clock' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm0 2a8 8 0 1 1 0 16 8 8 0 0 1 0-16zm-1 3v6l5 3 1-1.7-4-2.4V7z"/>',
    'leaf' => '<path d="M20 3C10 3 4 8 4 15c0 1.8.5 3.4 1.3 4.7L3.6 21.4 5 22.8l1.7-1.7A8 8 0 0 0 11 22c7 0 10-7 9-19zM11 20c-1 0-2-.2-2.8-.6C10 15 13 12 17 10c-4.6 1.2-8 4.3-9.9 8.1A6 6 0 0 1 6 15c0-5 4-9.6 12-10-.1 8.6-2.8 15-7 15z"/>',
    'flask' => '<path d="M9 2h6v2h-1v5.3l5.6 9.7A2 2 0 0 1 17.9 22H6.1a2 2 0 0 1-1.7-3l5.6-9.7V4H9zm3 9.2L8.6 17h6.8z"/>',
    'expert' => '<path d="M12 2a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm0 10c4.4 0 8 2 8 4.5V22H4v-3.5C4 16 7.6 14 12 14zm0 2c-3.3 0-6 1.3-6 2.5V20h12v-1.5c0-1.2-2.7-2.5-6-2.5z"/>',
    'home' => '<path d="M12 3l9 8h-3v9h-5v-6h-2v6H6v-9H3z"/>',
    'shield' => '<path d="M12 2l8 3v6c0 5-3.4 9.4-8 11-4.6-1.6-8-6-8-11V5zm-1.2 13.2l5.6-5.6-1.4-1.4-4.2 4.2-2-2-1.4 1.4z"/>',
  ];
  $ico = fn ($k, $s = 24) => '<svg viewBox="0 0 24 24" width="'.$s.'" height="'.$s.'" aria-hidden="true"><g fill="currentColor">'.$icons[$k].'</g></svg>';
  $efficacy = [
    ['clock', '১০ মিনিটেই আরাম', 'চুলকানি আর জ্বালাপোড়া থেকে দ্রুত আরাম।'],
    ['leaf', 'প্রাকৃতিক সমাধান', 'প্রাকৃতিক উপাদানে তৈরি, কড়া কেমিক্যাল ছাড়া, মৃদু।'],
    ['flask', 'বিজ্ঞানে পরীক্ষিত', 'আধুনিক বিজ্ঞানে তৈরি, BCSIR ল্যাবে পরীক্ষিত।'],
    ['expert', 'বিশেষজ্ঞের সাথে', 'কেনার পরও hair specialist-এর পরামর্শ।'],
    ['home', 'সহজ রুটিন', 'ঘরে বসে, দিনে কয়েক মিনিট।'],
    ['shield', 'পরিবারের সুরক্ষা', 'ছড়ানো ঠেকানোর সহজ গাইড।'],
  ];
  $certs = [
    ['cert1.webp', 'BCSIR এনালাইসিস রিপোর্ট (১)', [['প্রতিষ্ঠান', 'BCSIR ল্যাবরেটরিজ, ঢাকা'], ['নমুনা', 'হেদায়া স্ক্যাল্প টনিক']], 'নমুনাটি নিরাপদ এবং এতে pH ৭.২ পাওয়া গেছে।'],
    ['cert2.webp', 'BCSIR এনালাইসিস রিপোর্ট (২)', [['প্রতিষ্ঠান', 'BCSIR ল্যাবরেটরিজ, ঢাকা'], ['নমুনা', 'হেদায়া ডিপ ক্লেনজিং শ্যাম্পু']], 'নমুনাটি pH ৬.৮, ব্যবহারের জন্য উপযুক্ত।'],
    ['cert3.webp', 'BSTI লাইসেন্স (স্ক্যাল্প রিফিল)', [['লাইসেন্স নম্বর', 'DHK-CM-0000000007410'], ['মেয়াদ', '২০২৬ - ২০২৯ পর্যন্ত']], 'গুণমান নিশ্চিত করার পর প্রদান করা হয়েছে।'],
    ['cert4.webp', 'BSTI লাইসেন্স (স্ক্যাল্প ওয়াশ)', [['লাইসেন্স নম্বর', 'DHK-CM-0000000007410'], ['মেয়াদ', '২০২৬ - ২০২৯ পর্যন্ত']], 'গুণমান নিশ্চিতকরণ সনদ।'],
  ];
  $items = [
    ['Infection Healer', '৳ ১,২৯০'],
    ['Infection Cleaner', '৳ ৯৯০'],
    ['সকল ধরনের সোরিয়াসিস (E-Book)', '৳ ৪৫০'],
    ['প্রাকৃতিক উপায় (E-Book)', '৳ ৬০০'],
    ['Private Facebook Support Group', '৳ ২০০'],
    ['24/7 স্পেশালিস্ট সাপোর্ট', 'PRICELESS'],
  ];
  $check = '<svg viewBox="0 0 20 20" width="20" height="20" aria-hidden="true"><circle cx="10" cy="10" r="10" fill="#3CC3A4"/><path d="M5.5 10.5l3 3 6-6.5" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
  $arrow = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M13 5l7 7-7 7-1.4-1.4 4.6-4.6H4v-2h12.2l-4.6-4.6z"/></svg>';
@endphp

@section('title', (string) ($product->meta_title ?: 'Dermafis — ফাঙ্গাল নিয়ে ভয় আর নয়।'))
@section('description', (string) ($product->meta_description ?: 'বিজ্ঞানে বুঝুন, প্রকৃতিতে যত্ন নিন। ১০ মিনিটেই স্ক্যাল্পের যন্ত্রণা থেকে মুক্তি।'))

@section('head')
<link rel="canonical" href="{{ url('/') }}">
<meta property="og:type" content="product">
<meta property="og:title" content="{{ $product->meta_title ?: 'Dermafis — ফাঙ্গাল নিয়ে ভয় আর নয়।' }}">
<meta property="og:image" content="{{ $img }}">
<meta property="product:price:amount" content="{{ $price }}">
<meta property="product:price:currency" content="{{ setting('store.currency', 'BDT') }}">
<link rel="preconnect" href="https://i.ytimg.com">
<link rel="dns-prefetch" href="https://www.youtube-nocookie.com">
<link rel="dns-prefetch" href="https://www.youtube.com">
<link rel="preload" as="image" href="https://i.ytimg.com/vi/S1hsY1Xqlfk/hqdefault.jpg" fetchpriority="high">
@endsection

@section('body')
<div class="topbar" id="countdownBar">
  <span class="tb-txt">অফার শেষ হতে বাকি</span>
  <span class="cd" id="countdown" aria-live="off"><b data-cd="h">১২</b><i>ঘ</i><b data-cd="m">০০</b><i>মি</i><b data-cd="s">০০</b><i>সে</i></span>
</div>

<header class="nav">
  <div class="wrap">
    <a class="nav-brand" href="{{ url('/') }}" aria-label="Dermafis">
      <img src="{{ $mark }}" alt="" width="40" height="33">
      <span>Dermafis</span>
    </a>
    <a href="#order" class="nav-cta" data-order-cta="header">অর্ডার করুন</a>
  </div>
</header>

<main>
{{-- ── ভয় · hook ─────────────────────────────────────────────── --}}
<section data-section="hero" class="hero">
  <div class="wrap narrow hero-col">
    <span class="kicker"><i></i>১ লাখের বেশি মানুষের ভরসা</span>
    <h1>ফাঙ্গাল নিয়ে <span class="hl">ভয়</span> আর নয়।</h1>
    <p class="usp">১০ মিনিটেই স্ক্যাল্পের যন্ত্রণা থেকে মুক্তি</p>
    <div class="video-box">
      <button type="button" class="yt" data-yt="S1hsY1Xqlfk" data-title="Hero ভিডিও" aria-label="ভিডিও চালু করুন">
        <img src="https://i.ytimg.com/vi/S1hsY1Xqlfk/hqdefault.jpg" alt="" width="480" height="360" fetchpriority="high">
        <span class="play" aria-hidden="true"></span>
      </button>
    </div>
    <p class="lead"><b>বিজ্ঞানে বুঝুন, প্রকৃতিতে যত্ন নিন।</b> প্রাকৃতিক উপাদানে তৈরি, ল্যাবে পরীক্ষিত Dermafis স্ক্যাল্প কেয়ার কম্বো।</p>
    <a href="#order" class="btn-cta" data-order-cta="hero">এখনই অর্ডার করুন {!! $arrow !!}</a>
    <p class="micro">ক্যাশ অন ডেলিভারি · {{ $delivery > 0 ? 'দ্রুত ডেলিভারি' : 'ফ্রি হোম ডেলিভারি' }} · মানি ব্যাক গ্যারান্টি</p>
  </div>
  <!-- <ol class="journey" aria-label="ভয় থেকে নির্ভয়">
    <li class="on">ভয়</li><li>জানা</li><li>ভরসা</li><li>নির্ভয়</li>
  </ol> -->
</section>

<section data-section="symptoms" class="sec" style="border-top: 2px solid #eee;">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০১</b>ভয়: কেন বিপজ্জনক</span>
      <h2>আপনার স্ক্যাল্পে কি এই <span class="accent">লক্ষণগুলো</span> আছে?</h2>
      <p class="sub">লক্ষণ মিলে গেলে অপেক্ষা নয়, শুরুতেই থামান।</p>
    </header>
    <div class="grid4">
      @foreach($symptoms as [$file, $label])
      <figure class="sym">
        <img src="{{ asset('images/hh/'.$file) }}" alt="{{ $label }}" width="300" height="300" loading="lazy" decoding="async">
        <figcaption>{{ $label }}</figcaption>
      </figure>
      @endforeach
    </div>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="symptoms">শুরুতেই থামান, অর্ডার করুন {!! $arrow !!}</a></div>
  </div>
</section>

{{-- ── জানা · বিজ্ঞান ─────────────────────────────────────────── --}}
<section data-section="facts" class="sec soft">
  <div class="wrap narrow">
    <header class="sh">
      <span class="step"><b>০২</b>বিজ্ঞান: বুঝিয়ে দিই</span>
      <h2>ভয় কাটে <span class="accent">জানলে</span></h2>
      <p class="sub">যে ভুল ধারণাগুলো সমস্যা বাড়ায়</p>
    </header>
    <div class="facts">
      @foreach($facts as [$no, $yes])
      <article class="fact">
        <p class="no"><span>ভুল</span>{{ $no }}</p>
        <p class="yes"><span>সঠিক</span>{{ $yes }}</p>
      </article>
      @endforeach
    </div>
  </div>
</section>

{{-- ── ভরসা · প্রকৃতি ────────────────────────────────────────── --}}
<section data-section="efficacy" class="sec" id="product-details">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০৩</b>প্রকৃতি: সমাধান</span>
      <h2>প্রকৃতিতে যত্ন, <span class="accent">বিজ্ঞানে পরীক্ষিত</span></h2>
    </header>
    <ul class="proof">
      <li><b>100K+</b><span>মানুষের অভিজ্ঞতা</span></li>
      <li><b>১০ মিনিট</b><span>আরাম শুরু</span></li>
      <li><b>BCSIR</b><span>ল্যাবে পরীক্ষিত</span></li>
    </ul>
    <div class="sol">
      <div class="prod-card">
        <img src="{{ $img }}" alt="{{ $product->name }}" width="800" height="800" loading="lazy" decoding="async">
        <div class="prod-meta">
          <b>Dermafis স্ক্যাল্প কেয়ার কম্বো</b>
          <span>আজকের অফার <em>৳{{ (int) $price }}</em>@if($regular > $price) <s>৳{{ number_format($regular) }}</s>@endif</span>
        </div>
        <a href="#order" class="btn-cta" data-order-cta="efficacy">অর্ডার করুন {!! $arrow !!}</a>
      </div>
      <ul class="benefits">
        @foreach($efficacy as [$k, $t, $d])
        <li><span class="bi">{!! $ico($k) !!}</span><div><b>{{ $t }}</b><span>{{ $d }}</span></div></li>
        @endforeach
      </ul>
    </div>
  </div>
</section>

<section data-section="certs" class="sec soft">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০৩</b>ল্যাবে পরীক্ষিত</span>
      <h2>সরকারি প্রতিষ্ঠানে <span class="accent">পরীক্ষিত ও অনুমোদিত</span></h2>
      <p class="sub">BCSIR ও BSTI · ছবিতে চাপ দিয়ে বড় করে দেখুন</p>
    </header>
    <div class="certs" data-lb-group="certs">
      @foreach($certs as [$file, $title, $rows, $text])
      <article class="cert">
        <button type="button" class="shot" data-lb="{{ asset('images/hh/'.$file) }}" aria-label="{{ $title }} বড় করে দেখুন">
          <img src="{{ asset('images/hh/'.$file) }}" alt="{{ $title }}" loading="lazy" decoding="async" width="400" height="560">
        </button>
        <h3>{{ $title }}</h3>
        <dl>@foreach($rows as [$k, $v])<dt>{{ $k }}:</dt><dd>{{ $v }}</dd>@endforeach</dl>
        <p>{{ $text }}</p>
      </article>
      @endforeach
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করুন →</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="certs">পরীক্ষিত সমাধান নিন {!! $arrow !!}</a></div>
  </div>
</section>

<section data-section="videos" class="sec dark">
  <div class="wrap">
    <header class="sh">
      <span class="step"><b>০৩</b>বাস্তব মানুষের অভিজ্ঞতা</span>
      <h2>যারা ভয় <span class="accent">পার হয়ে এসেছেন</span></h2>
    </header>
    <div class="vgrid">
      @foreach($yt as $id)
      <button type="button" class="yt" data-yt="{{ $id }}" data-title="রিভিউ ভিডিও {{ $loop->iteration }}" aria-label="রিভিউ ভিডিও চালু করুন">
        <img src="https://i.ytimg.com/vi/{{ $id }}/hqdefault.jpg" alt="" width="480" height="360" loading="lazy" decoding="async">
        <span class="play" aria-hidden="true"></span>
      </button>
      @endforeach
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করে আরও ভিডিও দেখুন →</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="videos">আমিও শুরু করতে চাই {!! $arrow !!}</a></div>
  </div>
</section>

<section data-section="reviews" class="sec">
  <div class="wrap">
    <div class="ubp">
      <b>100K<i>+</i></b>
      <div>
        <h2>আপনি একা নন</h2>
        <p>১ লাখের বেশি মানুষ এই ভয় পার হয়ে এসেছেন।</p>
      </div>
    </div>
    <div class="hscroll" data-lb-group="reviews">
      @for($i = 1; $i <= 6; $i++)
      <button type="button" class="shot" data-lb="{{ asset('images/hh/review'.$i.'.webp') }}" aria-label="রিভিউ {{ $i }} বড় করে দেখুন">
        <img src="{{ asset('images/hh/review'.$i.'.webp') }}" alt="গ্রাহকের রিভিউ {{ $i }}" loading="lazy" decoding="async" width="320" height="560">
      </button>
      @endfor
    </div>
    <p class="swipe-hint" aria-hidden="true">← স্লাইড করুন · চাপ দিয়ে বড় করে দেখুন →</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="reviews">আমিও ভয় কাটাতে চাই {!! $arrow !!}</a></div>
  </div>
</section>

{{-- ── নির্ভয় · এখনই ─────────────────────────────────────────── --}}
<section data-section="package" class="sec soft">
  <div class="wrap narrow">
    <header class="sh">
      <span class="step"><b>০৪</b>এখনই: সিদ্ধান্ত</span>
      <h2>আজই শুরু করুন, <span class="accent">পরিবারকেও বাঁচান</span></h2>
    </header>
    <div class="pkg">
      <div class="pkg-head">
        <img src="{{ asset('images/hh/offer-tag.webp') }}" alt="" width="60" height="60" loading="lazy" decoding="async">
        <div><h3>কম্বো প্যাকেজে যা যা পাচ্ছেন</h3><p>আজকের বিশেষ অফার</p></div>
      </div>
      <ul class="pkg-items">
        @foreach($items as [$name, $val])<li>{!! $check !!}<span>{{ $name }}</span><b>{{ $val }}</b></li>@endforeach
      </ul>
      <div class="pkg-total">
        @if($regular > $price)<p class="was">রেগুলার মূল্য <s>৳ {{ bn_digits(number_format($regular)) }}</s></p>@endif
        <p class="offer">আজ মাত্র <b>৳{{ (int) $price }}</b></p>
        <a href="#order" class="btn-cta" data-order-cta="package">অফার মূল্যে অর্ডার করুন {!! $arrow !!}</a>
      </div>
    </div>
    <ul class="trust">
      <li><span class="ti"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M2 6h20v12H2zm2 2v8h16V8zm8 1.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM5 9h2v2H5zm12 4h2v2h-2z"/></svg></span><b>ক্যাশ অন ডেলিভারি</b><span>হাতে পেয়ে, দেখে পেমেন্ট</span></li>
      <li><span class="ti">{!! $ico('leaf') !!}</span><b>প্রাকৃতিক ও মৃদু</b><span>কড়া কেমিক্যাল ছাড়া</span></li>
      <li><span class="ti"><svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M12 4a8 8 0 0 1 7.7 6H22l-3.5 4-3.5-4h2.6A6 6 0 1 0 12 18a6 6 0 0 0 4.2-1.7l1.4 1.4A8 8 0 1 1 12 4zm-1 4h2v4.4l3 1.8-1 1.7-4-2.4z"/></svg></span><b>মানি ব্যাক গ্যারান্টি</b><span>১৫–৩০ দিনে কাজ না হলে</span></li>
      <li><span class="ti">{!! $ico('expert') !!}</span><b>বিক্রির পরেও পাশে</b><span>Specialist সাপোর্ট ২৪/৭</span></li>
    </ul>
  </div>
</section>

<section data-section="order" class="sec order-sec" id="order">
  <div class="wrap narrow">
    <header class="sh">
      <span class="step"><b>✓</b>শেষ ধাপ</span>
      <h2>অর্ডার করতে <span class="accent">ফর্মটি পূরণ করুন</span></h2>
      <p class="sub">মাত্র ৩টি তথ্য · আমাদের প্রতিনিধি ফোন করে কনফার্ম করবেন</p>
    </header>
    @if($recentOrder)
    <div class="ordered" id="alreadyOrdered" data-clarity-mask="true">
      <div class="ordered-tick" aria-hidden="true">✓</div>
      <h3>আপনি অর্ডার করেছেন!</h3>
      <p>আমাদের প্রতিনিধি শীঘ্রই আপনাকে কল করে অর্ডারটি কনফার্ম করবেন।</p>
      <p class="ordered-no">অর্ডার নম্বর: <b>{{ $recentOrder->order_number }}</b></p>
      <a class="btn-cta" href="{{ route('order.success', $recentOrder) }}">অর্ডারের বিস্তারিত দেখুন</a>
      @if($tel)<p class="ordered-help">কোনো পরিবর্তন করতে চাইলে কল করুন: <a href="tel:{{ $tel }}">{{ $phone }}</a></p>@endif
    </div>
    @else
    @if($tester)<p class="tester-note">Tester mode: no 24-hour limit in this browser.</p>@endif
    <form id="checkoutForm" class="order" novalidate data-clarity-mask="true" autocomplete="on">
      <div class="col">
        <h3>আপনার তথ্য</h3>
        <div class="fld" data-f="name">
          <label for="f_name">আপনার নাম <abbr title="required">*</abbr></label>
          <input id="f_name" name="name" type="text" autocomplete="name" maxlength="120" required aria-describedby="e_name">
          <p class="msg" id="e_name" role="alert"></p>
        </div>
        <div class="fld" data-f="address">
          <label for="f_address">সম্পূর্ণ ঠিকানা <abbr title="required">*</abbr></label>
          <input id="f_address" name="address" type="text" autocomplete="street-address" maxlength="500" required aria-describedby="e_address" placeholder="বাসা/রোড, এলাকা, থানা, জেলা">
          <p class="msg" id="e_address" role="alert"></p>
        </div>
        <div class="fld" data-f="phone">
          <label for="f_phone">মোবাইল নম্বর <abbr title="required">*</abbr></label>
          <input id="f_phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" maxlength="30" required aria-describedby="e_phone" placeholder="01XXXXXXXXX">
          <p class="msg" id="e_phone" role="alert"></p>
        </div>
        <div class="ship">
          <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true"><path fill="currentColor" d="M3 5h11v9h1.2a3 3 0 0 1 5.6 0H22v-4.2L19.2 7H16V5h3.8L24 9.2V16h-2.2a3 3 0 0 1-5.6 0H9.8a3 3 0 0 1-5.6 0H1V5h2zm4 9a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm12 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/></svg>
          <span>{{ $delivery > 0 ? 'ডেলিভারি চার্জ '.$money($delivery) : 'সারা বাংলাদেশে ফ্রি ডেলিভারি' }}</span>
        </div>
      </div>
      <div class="col">
        <h3>আপনার অর্ডার</h3>
        <table class="sum">
          <tr><th>পণ্য</th><th>মূল্য</th></tr>
          <tr><td>{{ $product->name }} <b>× 1</b></td><td>{{ $money($price) }}</td></tr>
          <tr><td>সাবটোটাল</td><td>{{ $money($price) }}</td></tr>
          <tr><td>ডেলিভারি</td><td>{{ $delivery > 0 ? $money($delivery) : 'ফ্রি!' }}</td></tr>
          <tr class="tot"><td>সর্বমোট</td><td>{{ $money($total) }}</td></tr>
        </table>
        <div class="paybox">
          <label><input type="radio" checked disabled> ক্যাশ অন ডেলিভারি</label>
          <p>পণ্য হাতে পেয়ে মূল্য পরিশোধ করুন।</p>
        </div>
        <button type="submit" class="place" id="submitBtn">অর্ডার কনফার্ম করুন {{ $money($total) }}</button>
        <p class="secure">🔒 আপনার তথ্য শুধু ডেলিভারির জন্য ব্যবহার হবে</p>
      </div>
    </form>
    @endif
  </div>
</section>

<section data-section="contact" class="sec contact-sec">
  <div class="wrap narrow center">
    <h2>প্রশ্ন আছে? <span class="accent">সরাসরি কথা বলুন</span></h2>
    <div class="contact">
      @if($messenger)<a class="c-msg" href="{{ $messenger }}" target="_blank" rel="noopener" data-clarity-event="messenger_click">মেসেঞ্জার</a>@endif
      @if($wa)<a class="c-wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" data-clarity-event="whatsapp_click">WhatsApp</a>@endif
      @if($tel)<a class="c-call" href="tel:{{ $tel }}" data-clarity-event="call_click">কল করুন</a>@endif
    </div>
    <p class="doc-note"><b>সৎ পরামর্শ:</b> খোলা ক্ষত, পুঁজ, ফোলা বা জ্বর থাকলে, বা ছোট বাচ্চার মাথায় দাগ হলে আগে ডাক্তার দেখান।</p>
    <div class="sec-cta"><a href="#order" class="btn-cta" data-order-cta="contact">এখনই অর্ডার করুন {!! $arrow !!}</a></div>
  </div>
</section>

<section class="signoff" aria-label="Dermafis">
  <div class="wrap">
    <img src="{{ $mark }}" alt="Dermafis" width="72" height="60" loading="lazy">
    <p>ফাঙ্গাল নিয়ে ভয় আর নয়।<small>বিজ্ঞানে বুঝুন, প্রকৃতিতে যত্ন নিন।</small></p>
  </div>
</section>
</main>

<div class="lb" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="ছবি">
  <button type="button" class="lb-x" data-lb-close aria-label="বন্ধ করুন">&times;</button>
  <button type="button" class="lb-nav lb-prev" data-lb-step="-1" aria-label="আগের ছবি">&#8249;</button>
  <img id="lightboxImg" src="" alt="">
  <button type="button" class="lb-nav lb-next" data-lb-step="1" aria-label="পরের ছবি">&#8250;</button>
  <span class="lb-count" id="lightboxCount"></span>
</div>

@unless($recentOrder)
<div class="sticky-order" id="stickyOrder">
  <div class="so-price"><b>{{ $money($total) }}</b>@if($regular > $price)<s>৳ {{ number_format($regular) }}</s>@endif</div>
  <a href="#order" class="so-btn" data-order-cta="sticky" data-goto-form>অর্ডার করুন</a>
</div>
@endunless

<div class="float">
  @if($wa)<a class="f-wa" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="WhatsApp" data-clarity-event="whatsapp_float">
    <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><path fill="#fff" d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3z"/></svg>
  </a>@endif
  @if($tel)<a class="f-call" href="tel:{{ $tel }}" aria-label="Call" data-clarity-event="call_float">
    <svg viewBox="0 0 24 24" width="26" height="26" aria-hidden="true"><path fill="#fff" d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1A17 17 0 0 1 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.3.2 2.5.6 3.6.1.3 0 .7-.2 1z"/></svg>
  </a>@endif
</div>
@endsection

@section('scripts')
<script id="hh-config" type="application/json">{!! json_encode(['product' => $productData, 'tracking' => $tracking, 'checkoutUrl' => route('checkout.store')], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
<script src="{{ asset('js/tracker.js') }}?v={{ filemtime(public_path('js/tracker.js')) }}" defer></script>
<script src="{{ asset('js/landing.js') }}?v={{ filemtime(public_path('js/landing.js')) }}" defer></script>
@endsection
