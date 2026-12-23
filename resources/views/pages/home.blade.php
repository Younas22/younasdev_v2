@extends('common.layout')
@section('content')
@php
    $img = fn ($path) => pub_asset('public/assets/images/' . $path);
    $ver = fn ($path) => pub_asset('public/assets/' . $path) . '?v=1';

    // Selected work: text comes from project.json, so the Projects page stays the single source.
    $allProjects = collect(json_decode(file_get_contents(base_path('project.json')), true))->keyBy('title');
    $work = collect(['PKWORLD' => 'pkworld', 'Khattak Hotel' => 'khattakhotel', 'Rinmora' => 'rinmora', 'Idara Al Iblagh' => 'idaraaliblagh', 'TeachME' => 'teachme', 'Dispofficine' => 'dispofficine', 'PHPTRAVELS' => 'phptravels'])
        ->filter(fn ($file, $title) => $allProjects->has($title));

    // 20 days x 20 emails: which dots become replies (40) and which of those become clients (8).
    $replies = collect(range(0, 39))->map(fn ($i) => ($i * 37 + 11) % 400);
    $clients = $replies->filter(fn ($dot, $i) => $i % 5 === 2);

    $frameworks = [
        ['name' => 'GROW', 'job' => 'Find leads', 'steps' => [
            ['Generic', 'low quality'], ['Running', 'active business'], ['Organized', 'avoid, slow'], ['Working', 'best leads'],
        ]],
        ['name' => 'BRIGHT', 'job' => 'Qualify leads', 'steps' => [
            ['Business', 'active check'], ['Reach', 'decision maker'], ['Identify', 'the problem'], ['Good', 'lead select'], ['Handle', 'right contact'], ['Timing', 'follow-up'],
        ]],
        ['name' => 'MACTER', 'job' => 'Reach out', 'steps' => [
            ['Mail', 'first touch'], ['Ask', 'qualify'], ['Chat', 'engage'], ['Talk', 'build trust'], ['Easy', 'close the deal'], ['Read', 'follow up'],
        ]],
    ];

    // Review screenshots, with their text for screen readers.
    $reviews = [
        1 => 'Thanks for providing such type of valuable stuff',
        2 => 'Most Recommend Books. Arslan Ahmad',
        3 => 'Best and real practical knowledge, thanks, sir',
        4 => 'I purchased this guide to Grow my leads. It has simple and practical steps to achieve actual results. Highly recommend this to developer or freelancer looking to actively grow their portfolio! Thanks Younas Dev.',
        5 => "It's straight to the point. Thanks",
        6 => 'Great resource for beginners. Ibtsam Khan',
        7 => "It's helpful but theoretical",
        8 => 'Excellent work thanks',
        9 => 'Very informative and practical method for client hunting',
        10 => 'Easy to understand and truly appreciated for its practical, step-by-step approach to getting clients.',
        11 => 'I appreciate your work and support to share your premium knowledge everyone. Thanks',
        12 => 'This is really Amazing.. much helpful',
        13 => 'Smart approach for client hunting!',
        14 => 'Amazing strategy for clients hunting',
        15 => 'Awesome strategy for clients hunting. 100% recommended',
        16 => "Recently I watch complete video about how to close 8 clients methods I'm really shocked about this strategy. Thank you for sharing this informative strategy. M Irfan Ul Rehman",
        17 => 'This is going to be huge, I learnt some good stuff',
        18 => 'Amazing strategy for clients hunting',
        19 => 'very helpful and informative',
        20 => 'I appreciate your work and support to share your premium knowledge everyone. Thanks',
        21 => 'Very useful guide',
    ];
    $reviewRows = collect($reviews)->chunk(11);

    $whatsapp = 'https://wa.me/923460820722';
    $calendly = 'https://calendly.com/younasdev/strategy-call';
    $gumroad = 'https://younasphere34.gumroad.com/l/8-ClientsBlueprint';
@endphp

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Overpass:wght@700..900&display=swap">
<link rel="stylesheet" href="{{ $ver('css/home.css') }}">

<main class="yd" id="yd-home">

    {{-- 1. HERO --}}
    <section id="home" class="yd-hero">
        <div class="yd-hero-copy">
            <h1>Younas Dev builds booking platforms and SaaS that bring in clients.</h1>
            <p class="yd-lead">
                I'm a software engineer in Pakistan with 7+ years in PHP Laravel, travel tech and local SEO.
                I build systems that generate bookings, leads and revenue, not just websites.
            </p>
            <div class="yd-actions">
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="yd-btn yd-btn-green"><i class="fab fa-whatsapp" aria-hidden="true"></i> Hire me on WhatsApp</a>
                <a href="{{ $calendly }}" target="_blank" rel="noopener" class="yd-btn yd-btn-line">Book a free call</a>
            </div>
            <p class="yd-available"><span aria-hidden="true"></span> Available for new projects</p>
            <p class="yd-worked">
                Worked with
                <a href="https://phptravels.com/" target="_blank" rel="noopener">PHPTRAVELS</a>,
                <a href="https://growthaccess.ae/" target="_blank" rel="noopener">Growth Access</a> and
                <a href="https://avantcoretech.com/" target="_blank" rel="noopener">Avantcore Tech</a>
            </p>
        </div>

        <div class="yd-map" data-play>
            <svg class="yd-map-art" viewBox="0 0 800 800" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <path class="yd-water" d="M-20 560 C120 520 150 640 290 650 S470 720 520 820 L-20 820Z"/>
                <path class="yd-park" d="M560 60 L742 104 L712 232 L530 188Z"/>
                <g class="yd-street">
                    <path d="M-20 60 L820 262M-20 150 L820 352M-20 330 L820 532M-20 420 L820 622M150 610 L820 772"/>
                    <path d="M92 -20 L-40 530M182 -20 L42 566M362 -20 L204 640M452 -20 L282 690M632 -20 L432 820M722 -20 L520 820M812 -20 L610 820"/>
                </g>
                <g class="yd-road">
                    <path d="M-20 240 L820 442"/>
                    <path d="M272 -20 L122 604"/>
                    <path d="M542 -20 L342 820"/>
                </g>
                <g class="yd-ping"><circle cx="400" cy="470" r="60"/><circle cx="400" cy="470" r="60"/></g>
                <g class="yd-routes">
                    <path id="yd-r1" pathLength="1" d="M160 283 L400 341 L400 470"/>
                    <path id="yd-r2" pathLength="1" d="M233 143 L480 203 L447 352 L400 470"/>
                    <path id="yd-r3" pathLength="1" d="M664 183 L625 395 L447 352 L400 470"/>
                    <path id="yd-r4" pathLength="1" d="M690 502 L603 481 L400 470"/>
                </g>
                <g class="yd-travel">
                    <circle r="7"><animateMotion dur="3.6s" begin="0s" repeatCount="indefinite"><mpath href="#yd-r1"/></animateMotion></circle>
                    <circle r="7"><animateMotion dur="4.4s" begin="-1.2s" repeatCount="indefinite"><mpath href="#yd-r2"/></animateMotion></circle>
                    <circle r="7"><animateMotion dur="5s" begin="-2.6s" repeatCount="indefinite"><mpath href="#yd-r3"/></animateMotion></circle>
                    <circle r="7"><animateMotion dur="3.8s" begin="-.6s" repeatCount="indefinite"><mpath href="#yd-r4"/></animateMotion></circle>
                </g>
                @foreach ([[160, 283], [233, 143], [664, 183], [690, 502]] as $i => [$x, $y])
                    <g transform="translate({{ $x }} {{ $y }})">
                        <g class="yd-pin" style="--i:{{ $i }}">
                            <path d="M0 0 C-7 -17 -24 -27 -24 -46 A24 24 0 1 1 24 -46 C24 -27 7 -17 0 0Z"/>
                            <circle cy="-46" r="9"/>
                        </g>
                    </g>
                @endforeach
            </svg>
            <img class="yd-portrait" src="{{ $img('home/hero.webp') }}" width="880" height="1000" fetchpriority="high"
                 alt="Younas Dev, PHP Laravel and travel tech developer">
        </div>
    </section>

    {{-- 2. FACTS --}}
    <section class="yd-facts yd-wrap">
        <dl class="yd-numbers" data-play>
            <div><dt>years of experience</dt><dd data-count="7" data-suffix="+">7+</dd></div>
            <div><dt>clients worldwide</dt><dd data-count="100" data-suffix="+">100+</dd></div>
            <div><dt>SaaS users</dt><dd data-count="1000" data-suffix="+">1,000+</dd></div>
            <div><dt>leads generated</dt><dd data-count="50000" data-suffix="+">50,000+</dd></div>
        </dl>
        <div class="yd-about">
            <p>
                I specialize in high-converting travel booking platforms, scalable Laravel applications, and local SEO that
                brings in real bookings and leads.
            </p>
            <p>
                I built <a href="https://customernearme.com/" target="_blank" rel="noopener">CustomerNearMe</a>, a SaaS that
                freelancers use to find and close clients faster, and wrote the
                <a href="{{ $gumroad }}" target="_blank" rel="noopener">8 Clients Blueprint</a>. I've also delivered SaaS,
                travel tech and automation projects on <a href="https://www.fiverr.com/" target="_blank" rel="noopener">Fiverr</a>
                and <a href="https://www.upwork.com/" target="_blank" rel="noopener">Upwork</a>.
            </p>
        </div>
    </section>

    {{-- 3. WORK --}}
    <section class="yd-work yd-wrap">
        <div class="yd-work-head">
            <h2>Recent work</h2>
            <a href="{{ route('projects') }}" class="yd-link">See all projects</a>
        </div>
        <div class="yd-work-grid">
            @foreach ($work as $title => $file)
                <a class="yd-project" href="{{ url('project/' . strtolower(str_replace(' ', '-', $title))) }}">
                    <span class="yd-shot"><img src="{{ $img("home/$file.webp") }}" alt="{{ $title }} website" loading="lazy" width="900" height="415"></span>
                    <span class="yd-project-name">{{ $title }}</span>
                    <span class="yd-project-text">{{ $allProjects[$title]['short_detail'] }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- 4. CUSTOMERNEARME --}}
    <section id="story" class="yd-story">
        <div class="yd-wrap">
            <h2 class="yd-big">Stop hunting clients.<br>Let the system find them.</h2>
            <a class="yd-search" href="https://customernearme.com/" target="_blank" rel="noopener" aria-label="Try CustomerNearMe">
                <i class="fas fa-location-dot" aria-hidden="true"></i>
                <span class="yd-search-text" aria-hidden="true"><span data-type="gyms|restaurants|agencies">gyms</span> near me</span>
                <span class="yd-search-go" aria-hidden="true">Try CustomerNearMe</span>
            </a>
            <div class="yd-story-grid">
                <img class="yd-poster" src="{{ $img('personal/customernearme.jpg') }}" width="880" height="1168" loading="lazy"
                     alt="CustomerNearMe: build your own client pipeline using Google Maps data">
                <div class="yd-story-copy">
                    <h3>I was tired of chasing clients, so I built a system instead.</h3>
                    <p>
                        When I started freelancing, the hardest part wasn't coding. It was finding clients. Cold emails, random DMs
                        and freelance marketplaces were unpredictable and exhausting.
                    </p>
                    <p>
                        Every day I saw thousands of real businesses on Google Maps: gyms, restaurants and agencies, all needing
                        websites, SEO and automation. There was no simple way to connect freelancers with them.
                    </p>
                    <p>
                        That's when I started building CustomerNearMe. It turns Google Maps into your personal client pipeline, with
                        real businesses, real leads and no platform fees. <strong>1,000+ freelancers use it, and it has found 50K+ real leads.</strong>
                    </p>
                    <ul class="yd-ticks">
                        <li>Built from my own struggle as a freelancer</li>
                        <li>Replaces guesswork with real business data</li>
                        <li>Helps you find clients who actually need you</li>
                        <li>Designed for speed, simplicity and results</li>
                    </ul>
                    <a class="yd-link" href="{{ $whatsapp }}?text=Tell%20me%20your%20story%20behind%20CustomerNearMe" target="_blank" rel="noopener">Ask me why I built it</a>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. BLUEPRINT --}}
    <section id="blueprint" class="yd-blueprint">
        <div class="yd-wrap">
            <h2 class="yd-big">8 clients in 30 days.<br>One system, zero platforms.</h2>
            <p class="yd-lead">
                When I lost my job in 2022, I thought freelancing would be easy. I joined Fiverr and Upwork, sent proposals, and
                nothing worked, because I had no system. After months of testing and failure I found a repeatable method for direct
                outreach, and packaged it into a guide anyone can follow.
            </p>

            <div class="yd-math" data-math>
                <div class="yd-dots" role="img" aria-label="A grid of 400 dots, one per email. 40 are marked as replies and 8 of those as clients.">
                    @for ($i = 0; $i < 400; $i++)
                        <i style="--d:{{ intdiv($i, 20) }}" @class(['is-reply' => $replies->contains($i), 'is-client' => $clients->contains($i)])></i>
                    @endfor
                </div>
                <div class="yd-math-copy">
                    <h3>The math behind the system</h3>
                    <ol>
                        <li class="s-sent"><b data-n="400">400</b> <span>emails: 20 a day for 20 days</span></li>
                        <li class="s-reply"><b data-n="40">40</b> <span>replies, if 1 in 10 writes back</span></li>
                        <li class="s-client"><b data-n="8">8</b> <span>clients, if 1 in 5 replies signs</span></li>
                    </ol>
                    <button type="button" class="yd-btn yd-btn-line" data-replay hidden>Run it again</button>
                </div>
            </div>

            <h3 class="yd-sub yd-frames-title">How the system works</h3>
            <ol class="yd-frames">
                @foreach ($frameworks as $f)
                    <li>
                        <h4>{{ $f['job'] }} <span>with {{ $f['name'] }}</span></h4>
                        <ul>
                            @foreach ($f['steps'] as [$word, $note])
                                <li><b>{{ $word }}</b><span>{{ $note }}</span></li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ol>

            <div class="yd-buy">
                <img src="{{ $img('personal/8clientsblueprint.jpg') }}" width="880" height="1168" loading="lazy" alt="8 Clients Blueprint cover">
                <div class="yd-buy-main">
                    <h3>Get the 8&nbsp;Clients Blueprint</h3>
                    <p class="yd-price"><span>$7.99</span> <s>$29.00</s></p>
                    <a href="{{ $gumroad }}" target="_blank" rel="noopener" class="yd-btn yd-btn-black">Download now</a>
                    <ul class="yd-ticks">
                        <li>Built from real freelancing experience, not theory</li>
                        <li>Built for direct cold outreach, with no platform fees</li>
                        <li>Simple enough for anyone to follow from day one</li>
                        <li>Psychology-based approach: no spam, no automation</li>
                    </ul>
                </div>
                <div class="yd-buy-for">
                    <h4>Who it's for</h4>
                    <ul>
                        <li>Freelancers who can't land clients consistently</li>
                        <li>Developers, designers and agencies doing cold outreach</li>
                        <li>Anyone leaving Fiverr or Upwork for direct clients</li>
                        <li>Beginners starting their first freelance hustle</li>
                        <li>Solopreneurs building a client pipeline from scratch</li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="yd-reviews">
            <div class="yd-wrap yd-reviews-head">
                <h3 class="yd-sub">Rated 5.0 by freelancers</h3>
                <p>300+ freelancers use the guide, and 50+ have left a review.</p>
                <button type="button" class="yd-link" data-pause hidden>Pause reviews</button>
            </div>
            @foreach ($reviewRows as $row)
                <div class="yd-lane" tabindex="0" role="group" aria-label="Customer reviews, row {{ $loop->iteration }}">
                    <div class="yd-track">
                        <div class="yd-set">
                            @foreach ($row as $n => $text)
                                <img src="{{ $img("bookreviews/{$n}r.png") }}" alt="5 stars: {{ $text }}" loading="lazy">
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- 6. FOLLOW --}}
    <section class="yd-follow">
        <div class="yd-wrap">
            <div>
                <h2>Follow my journey</h2>
                <p>I share tips on PHP, AI tools, freelancing and client hunting every week.</p>
            </div>
            <ul>
                <li><a href="https://www.youtube.com/@YounasDev" target="_blank" rel="noopener"><i class="fab fa-youtube" aria-hidden="true"></i> YouTube</a></li>
                <li><a href="https://www.linkedin.com/in/younasdev/" target="_blank" rel="noopener"><i class="fab fa-linkedin-in" aria-hidden="true"></i> LinkedIn</a></li>
                <li><a href="https://www.facebook.com/YounasDev" target="_blank" rel="noopener"><i class="fab fa-facebook-f" aria-hidden="true"></i> Facebook</a></li>
                <li><a href="https://x.com/YounasDev" target="_blank" rel="noopener"><i class="fab fa-x-twitter" aria-hidden="true"></i> X</a></li>
                <li><a href="https://github.com/younas22" target="_blank" rel="noopener"><i class="fab fa-github" aria-hidden="true"></i> GitHub</a></li>
            </ul>
        </div>
    </section>

    {{-- 7. CONTACT --}}
    <section class="yd-contact yd-wrap">
        <h2 class="yd-big">Ready to get clients, rank on Google, or build something real?</h2>
        <div class="yd-contact-row">
            <p class="yd-lead">
                Message me now. I reply in under 12 hours, and if it fits, we start within 48. No long proposals, no wasted time.
            </p>
            <div class="yd-contact-links">
                <a href="{{ $whatsapp }}" target="_blank" rel="noopener" class="yd-btn yd-btn-green"><i class="fab fa-whatsapp" aria-hidden="true"></i> Message me on +92 346 0820722</a>
                <a href="{{ $calendly }}" target="_blank" rel="noopener" class="yd-btn yd-btn-line">Book a free strategy call</a>
                <a href="mailto:hello@younasdev.com" class="yd-link">hello@younasdev.com</a>
            </div>
        </div>
    </section>
</main>

<script src="{{ $ver('js/home.js') }}" defer></script>
@endsection
