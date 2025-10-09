<script setup>
import { Link } from '@inertiajs/vue3'
import { ArrowRight, LogIn, MapPin, ShieldCheck, CalendarCheck, FileText, Flower2, Landmark, Trees, Bone } from 'lucide-vue-next'
</script>

<template>
  <div class="min-h-screen bg-gradient-to-b from-green-50 via-white to-green-50 text-gray-800">
    <!-- NAV -->
    <header class="sticky top-0 z-20 backdrop-blur bg-white/70 border-b border-green-100">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
        <div class="flex items-center gap-2">
          <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-green-600 text-white font-bold">MB</span>
          <span class="text-xl font-extrabold text-green-700 tracking-tight">MemoraBeth</span>
        </div>

        <nav class="hidden md:flex items-center gap-6 text-sm">
          <a href="#features" class="hover:text-green-700">Features</a>
          <a href="#brochure" class="hover:text-green-700">Brochure</a>
          <a href="#how" class="hover:text-green-700">How it works</a>
          <a href="#contact" class="hover:text-green-700">Contact</a>
        </nav>

        <div class="flex items-center gap-2">
          <Link :href="route('login')" class="hidden sm:inline-flex items-center gap-2 px-3 py-2 rounded-lg border border-green-600 text-green-700 font-medium hover:bg-green-50 transition">
            <LogIn class="w-4 h-4" /> Admin
          </Link>
          <Link :href="route('apply.create')" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-green-600 text-white font-semibold hover:bg-green-700 transition">
            Apply Now <ArrowRight class="w-4 h-4" />
          </Link>
        </div>
      </div>
    </header>

    <!-- HERO -->
    <section class="relative">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-16 lg:py-24 grid lg:grid-cols-2 gap-10 items-center">
        <div>
          <h1 class="text-4xl sm:text-5xl font-extrabold text-green-700 tracking-tight">
            Caring, organized, and dignified
          </h1>
          <p class="mt-4 text-lg text-gray-600 leading-relaxed">
            A modern platform for managing <span class="font-semibold text-green-700">burial services</span> at
            <span class="font-medium">Bethany Memorial Park, Tubigon</span>.
            Reserve lots, submit applications, and receive timely updates — all in one place.
          </p>

          <div class="mt-8 flex flex-col sm:flex-row gap-3">
            <Link :href="route('apply.create')" class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-green-600 text-white text-base font-semibold rounded-xl shadow hover:bg-green-700 transition">
              Apply for Burial Services
              <ArrowRight class="w-5 h-5" />
            </Link>
            <a href="/map" class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-green-600 text-green-700 rounded-xl hover:bg-green-50 transition">
              <MapPin class="w-5 h-5" /> View Park Map
            </a>
          </div>

          <p class="mt-4 text-sm text-gray-500">
            Need help? Call <a href="tel:+639000000000" class="text-green-700 font-medium hover:underline">+63 900 000 0000</a>
          </p>
        </div>

        <!-- Visual / Stats -->
        <div class="grid gap-4 sm:grid-cols-2">
          <div class="rounded-2xl bg-white shadow border border-green-100 p-5">
            <div class="flex items-center gap-3">
              <ShieldCheck class="w-6 h-6 text-green-700" />
              <h3 class="font-semibold">Secure & Reliable</h3>
            </div>
            <p class="mt-2 text-sm text-gray-600">
              Your information is handled with care. Staff-only admin ensures accuracy and privacy.
            </p>
          </div>
          <div class="rounded-2xl bg-white shadow border border-green-100 p-5">
            <div class="flex items-center gap-3">
              <CalendarCheck class="w-6 h-6 text-green-700" />
              <h3 class="font-semibold">Guided Scheduling</h3>
            </div>
            <p class="mt-2 text-sm text-gray-600">
              Coordinate interments and rites with our team for smooth arrangements.
            </p>
          </div>
          <div class="col-span-2 rounded-2xl bg-gradient-to-r from-green-600 to-green-700 text-white p-6">
            <p class="text-sm opacity-90">This week</p>
            <p class="mt-1 text-3xl font-extrabold">12 applications</p>
            <p class="opacity-90">and 7 reservations in progress</p>
          </div>
        </div>
      </div>
    </section>

    <!-- FEATURES -->
    <section id="features" class="py-14 border-t border-green-100 bg-white">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-green-800">What you can do</h2>
        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <div class="p-5 rounded-xl border border-green-100 bg-green-50/50">
            <FileText class="w-6 h-6 text-green-700" />
            <h3 class="mt-3 font-semibold">Customer Applications</h3>
            <p class="text-sm text-gray-600 mt-1">Submit details and receive confirmation via email.</p>
          </div>
          <div class="p-5 rounded-xl border border-green-100 bg-green-50/50">
            <CalendarCheck class="w-6 h-6 text-green-700" />
            <h3 class="mt-3 font-semibold">Interment Bookings</h3>
            <p class="text-sm text-gray-600 mt-1">Coordinate schedules and rites with our staff.</p>
          </div>
          <div class="p-5 rounded-xl border border-green-100 bg-green-50/50">
            <MapPin class="w-6 h-6 text-green-700" />
            <h3 class="mt-3 font-semibold">Lot Map (per lot)</h3>
            <p class="text-sm text-gray-600 mt-1">View lot status: vacant, reserved, or occupied.</p>
          </div>
          <div class="p-5 rounded-xl border border-green-100 bg-green-50/50">
            <ShieldCheck class="w-6 h-6 text-green-700" />
            <h3 class="mt-3 font-semibold">Admin Workflow</h3>
            <p class="text-sm text-gray-600 mt-1">Staff-only approvals keep records accurate.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- BROCHURE / PRODUCTS -->
    <section id="brochure" class="py-14 bg-gradient-to-b from-white to-green-50">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between">
          <h2 class="text-2xl font-bold text-green-800">Brochure</h2>
          <a href="/brochure" class="text-sm text-green-700 hover:underline">View full brochure →</a>
        </div>

        <div class="mt-8 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <article class="group rounded-2xl border border-green-100 bg-white p-5 hover:shadow transition">
            <div class="h-28 rounded-xl bg-gradient-to-br from-green-100 to-white flex items-center justify-center">
              <Landmark class="w-10 h-10 text-green-700" />
            </div>
            <h3 class="mt-4 font-semibold">Mausoleum</h3>
            <p class="text-sm text-gray-600 mt-1">Family mausoleums with premium locations.</p>
            <a href="/brochure?type=mausoleum" class="mt-3 inline-flex items-center gap-2 text-green-700 text-sm hover:underline">
              Learn more <ArrowRight class="w-4 h-4" />
            </a>
          </article>

          <article class="group rounded-2xl border border-green-100 bg-white p-5 hover:shadow transition">
            <div class="h-28 rounded-xl bg-gradient-to-br from-green-100 to-white flex items-center justify-center">
              <Trees class="w-10 h-10 text-green-700" />
            </div>
            <h3 class="mt-4 font-semibold">Garden Lot</h3>
            <p class="text-sm text-gray-600 mt-1">Serene, landscaped areas near walks and trees.</p>
            <a href="/brochure?type=garden" class="mt-3 inline-flex items-center gap-2 text-green-700 text-sm hover:underline">
              Learn more <ArrowRight class="w-4 h-4" />
            </a>
          </article>

          <article class="group rounded-2xl border border-green-100 bg-white p-5 hover:shadow transition">
            <div class="h-28 rounded-xl bg-gradient-to-br from-green-100 to-white flex items-center justify-center">
              <Flower2 class="w-10 h-10 text-green-700" />
            </div>
            <h3 class="mt-4 font-semibold">Lawn Lot</h3>
            <p class="text-sm text-gray-600 mt-1">Simple, dignified, staff-assigned placement.</p>
            <a href="/brochure?type=lawn" class="mt-3 inline-flex items-center gap-2 text-green-700 text-sm hover:underline">
              Learn more <ArrowRight class="w-4 h-4" />
            </a>
          </article>

          <article class="group rounded-2xl border border-green-100 bg-white p-5 hover:shadow transition">
            <div class="h-28 rounded-xl bg-gradient-to-br from-green-100 to-white flex items-center justify-center">
              <Bone class="w-10 h-10 text-green-700" />
            </div>
            <h3 class="mt-4 font-semibold">Ossuary</h3>
            <p class="text-sm text-gray-600 mt-1">Compact memorial options for families.</p>
            <a href="/brochure?type=ossuary" class="mt-3 inline-flex items-center gap-2 text-green-700 text-sm hover:underline">
              Learn more <ArrowRight class="w-4 h-4" />
            </a>
          </article>
        </div>
      </div>
    </section>

    <!-- HOW IT WORKS -->
    <section id="how" class="py-14 bg-white">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl font-bold text-green-800">How it works</h2>
        <ol class="mt-8 grid gap-6 sm:grid-cols-3">
          <li class="p-5 rounded-xl border border-green-100">
            <span class="text-xs font-semibold text-green-700">STEP 1</span>
            <h3 class="mt-1 font-semibold">Submit application</h3>
            <p class="text-sm text-gray-600 mt-1">Fill out the online form with contact and service details.</p>
          </li>
          <li class="p-5 rounded-xl border border-green-100">
            <span class="text-xs font-semibold text-green-700">STEP 2</span>
            <h3 class="mt-1 font-semibold">Staff review & guidance</h3>
            <p class="text-sm text-gray-600 mt-1">We’ll confirm details and guide you on rites and scheduling.</p>
          </li>
          <li class="p-5 rounded-xl border border-green-100">
            <span class="text-xs font-semibold text-green-700">STEP 3</span>
            <h3 class="mt-1 font-semibold">Approval & updates</h3>
            <p class="text-sm text-gray-600 mt-1">Receive status updates and confirmations via email/SMS.</p>
          </li>
        </ol>
      </div>
    </section>

    <!-- CTA -->
    <section class="py-14">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="rounded-2xl bg-gradient-to-r from-green-600 to-green-700 p-8 text-white flex flex-col md:flex-row items-center justify-between gap-4">
          <div>
            <h3 class="text-2xl font-extrabold">Start your application today</h3>
            <p class="opacity-90">Fast, guided, and respectful — we’re here to help.</p>
          </div>
          <Link :href="route('apply.create')" class="inline-flex items-center gap-2 bg-white text-green-700 font-semibold px-5 py-3 rounded-xl hover:bg-green-50 transition">
            Apply Now <ArrowRight class="w-5 h-5" />
          </Link>
        </div>
      </div>
    </section>

    <!-- FOOTER -->
    <footer id="contact" class="border-t border-green-100 bg-white">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
        <div>
          <div class="flex items-center gap-2 mb-2">
            <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-green-600 text-white font-bold">MB</span>
            <span class="font-bold text-green-700">MemoraBeth</span>
          </div>
          <p class="text-gray-600">Bethany Memorial Park, Tubigon, Bohol</p>
          <p class="mt-2">
            <a href="tel:+639000000000" class="text-green-700 hover:underline">+63 900 000 0000</a><br/>
            <a href="mailto:info@memorabeth.ph" class="text-green-700 hover:underline">info@memorabeth.ph</a>
          </p>
        </div>

        <div>
          <h4 class="font-semibold text-green-800">Hours</h4>
          <ul class="mt-2 text-gray-600">
            <li>Mon–Sat: 8:00 AM – 5:00 PM</li>
            <li>Sun & Holidays: By appointment</li>
          </ul>
        </div>

        <div>
          <h4 class="font-semibold text-green-800">Quick links</h4>
          <ul class="mt-2 space-y-1">
            <li><Link :href="route('apply.create')" class="hover:underline text-green-700">Apply for Services</Link></li>
            <li><a href="/brochure" class="hover:underline text-green-700">Brochure</a></li>
            <li><a href="/map" class="hover:underline text-green-700">Park Map</a></li>
          </ul>
        </div>

        <div>
          <h4 class="font-semibold text-green-800">Admin</h4>
          <p class="mt-2 text-gray-600">Staff access only</p>
          <Link :href="route('login')" class="inline-flex items-center gap-2 mt-2 px-3 py-2 rounded-lg border border-green-600 text-green-700 hover:bg-green-50 transition">
            <LogIn class="w-4 h-4" /> Login
          </Link>
        </div>
      </div>

      <div class="border-t border-green-100 py-4 text-center text-xs text-gray-500">
        © {{ new Date().getFullYear() }} MemoraBeth · All rights reserved · <a href="/privacy" class="hover:underline">Privacy</a> · <a href="/terms" class="hover:underline">Terms</a>
      </div>
    </footer>
  </div>
</template>
