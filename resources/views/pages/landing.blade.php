@extends('layouts.app')

@section('title', 'Tamat | Baca Berita Di Website Resmi Kecamatan Ujung Berung')

@section('content')
<div class="swiper mySwiper mt-9">
      <div class="swiper-wrapper">

      @foreach ( $banners as $banner )
        <div class="swiper-slide">
        <a href="{{ route('news.show', $banner->news->slug) }}" class="block">
            <div
              class="relative flex flex-col gap-1 justify-end p-3 h-72 rounded-xl bg-cover bg-center overflow-hidden"
              style="background-image: url('{{ asset('storage/' . $banner->news->thumbnail) }}')">
              <div
                class="absolute inset-x-0 bottom-0 h-full bg-gradient-to-t from-[rgba(0,0,0,0.4)] to-[rgba(0,0,0,0)] rounded-b-xl">
              </div>
              <div class="relative z-10 mb-3" style="padding-left: 10px;">
                <div class="bg-primary text-white text-xs rounded-lg w-fit px-3 py-1 font-normal mt-3">{{ $banner->news->newsCategory->title }}</div>
                <p class="text-3xl font-semibold text-white mt-1">{{ $banner->news->title }}</p>
                <div class="flex items-center gap-1 mt-1">
                  <img src="{{ asset('storage/' . $banner->news->author->avatar) }}" alt="" class="w-5 h-5 rounded-full">
                  <p class="text-white text-xs">{{ $banner->news->author->name }}</p></p>
                </div>
              </div>
            </div>
          </a>
        </div>
        @endforeach

      </div>
    </div>

    <!-- Berita Unggulan -->
    <div class="flex flex-col px-14 mt-10 ">
      <div class="flex flex-col md:flex-row justify-between items-center w-full mb-6">
        <div class="font-bold text-2xl text-center md:text-left">
          <p>Berita Unggulan</p>
          <p>Untuk Kamu</p>
        </div>
        <a href="semuaberita.html"
          class="bg-primary px-5 py-2 rounded-full text-white font-semibold mt-4 md:mt-0 h-fit">
          Lihat Semua
        </a>
      </div>
      <div class="grid sm:grid-cols-1 gap-5 lg:grid-cols-4">
        @foreach ($featureds as $featured)
        <a href="{{ route('news.show', $featured->slug) }}">
          <div
            class="border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer transition duration-300 ease-in-out" style="height: 100%;">
            <div class="bg-primary text-white rounded-full w-fit px-5 py-1 font-normal ml-2 mt-2 text-sm absolute">
              {{ $featured->newsCategory->title }}</div>
            <img src="{{ asset('storage/'.$featured->thumbnail) }}" alt="" class="w-full rounded-xl mb-3" style="height: 150px; object-fit: cover;">
            <p class="font-bold text-base mb-1">{{ $featured->title }}</p>
            <p class="text-slate-400">{{ \Carbon\Carbon::parse($featured->created_at)->format('d F Y') }}</p>
          </div>
        @endforeach
        </div>
    </div>

    <!-- Berita Terbaru -->
    <div class="flex flex-col px-4 md:px-10 lg:px-14 mt-10">
      <div class="flex flex-col md:flex-row w-full mb-6">
        <div class="font-bold text-2xl text-center md:text-left">
          <p>Berita Terbaru</p>
        </div>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-1 lg:grid-cols-12 gap-5">
        <!-- Berita Utama -->
        <div
          class="relative col-span-5 lg:row-span-3 border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer">
          <a href="{{ route('news.show', $news[0]->slug) }}">
            <div class="bg-primary text-white rounded-full w-fit px-4 py-1 font-normal ml-5 mt-5 absolute">
                {{ $news[0]->newsCategory->title }}
            </div>
            <img src="{{ asset('storage/' . $news[0]->thumbnail) }}" alt="berita1" class="rounded-2xl">
                <p class="font-bold text-xl mt-3">{{ $news[0]->title }}</p>
                <p class="text-slate-400 text-base mt-1">{!! \Str::limit($news[0]->content, 100) !!}</p>
                <p class="text-slate-400 text-base mt-1">{{ \Carbon\Carbon::parse($featured->created_at)->format('d F Y') }}</p>
          </a>
    </div>

        <!-- Berita 1 -->
         @foreach ($news->skip(1) as $new)
         <a href="{{ route('news.show', $new->slug) }}"
          class="relative col-span-5 flex flex-col h-fit md:flex-row gap-3 border border-slate-200 p-3 rounded-xl hover:border-primary hover:cursor-pointer">
          <div class="bg-primary text-white rounded-full w-fit px-4 py-1 font-normal ml-2 mt-2 absolute text-sm">
            {{ $new->newsCategory->title }}
          </div>
          <img src="{{ asset('storage/' . $new->thumbnail) }}" alt="berita2" class="rounded-xl md:max-h-48" style="width: 250px; object-fit: cover;">
          <div class="mt-2 md:mt-0">
            <p class="font-semibold text-lg">
                {{ $new->title }}</p>
            <p class="text-slate-400 mt-3 text-sm font-normal">
                {!! \Str::limit($new->content, 100) !!}
            </p>
            <p class="text-slate-400 text-base mt-1">{{ \Carbon\Carbon::parse($featured->created_at)->format('d F Y') }}</p>
          </div>
        </a>
         @endforeach
    </div>

</div>

    <!-- Author -->
    <div class="flex flex-col px-4 md:px-10 lg:px-14 mt-10">
      <div class="flex flex-col md:flex-row justify-between items-center w-full mb-6">
        <div class="font-bold text-2xl text-center md:text-left">
          <p>Author</p>
        </div>
      </div>
      <div class="grid grid-cols-1  sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
        <!-- Author 1 -->
         @foreach ($authors as $author)
         <a href="{{ route('author.show', $author->username) }}">
          <div
            class="flex flex-col items-center border border-slate-200 px-4 py-8 rounded-2xl hover:border-primary hover:cursor-pointer">
            <img src="{{ asset('storage/' . $author->avatar) }}" alt="" class="rounded-full w-24 h-24">
            <p class="font-bold text-xl mt-4">{{ $author->name }}</p>
            <p class="text-slate-400">{{ $author->news->count() }} Berita</p>
          </div>
        </a>
         @endforeach
      </div>
      <div class="bg-white py-12 px-4 md:px-10 lg:px-14">
    <div class="max-w-7xl mx-auto">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-8">Hubungi Kami</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">

            <a href="https://maps.google.com/?cid=12268887592579543651&g_mp=Cidnb29nbGUubWFwcy5wbGFjZXMudjEuUGxhY2VzLlNlYXJjaFRleHQ" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center p-6 bg-gray-50 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg text-gray-700">Alamat</h3>
                <p class="text-gray-500 mt-2">
                    Jl. Alun - Alun Utara No. 211, Ujung Berung, Kota Bandung, Jawa Barat 40616, Indonesia
                </p>
            </a>

            <a href="https://www.instagram.com/bdg.kec_ujungberung" target="_blank" rel="noopener noreferrer" class="flex flex-col items-center p-6 bg-gray-50 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center mb-4">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.675 1.625 4.848 4.849.058 1.265.07 1.645.07 4.851 0 3.206-.012 3.586-.07 4.85-2.062 4.847-1.63 4.675-4.848 4.849-1.265.058-1.645.07-4.85.07-3.206 0-3.586-.012-4.85-.07-3.252-.148-4.675-1.625-4.848-4.849-.058-1.265-.07-1.645-.07-4.85 0-3.205.012-3.585.07-4.85 1.83-4.847 1.625-4.673 4.849-4.848 1.265-.058 1.644-.07 4.85-.07zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.058 1.28-.072 1.688-.072 4.948 0 3.26.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.28.058 1.688.072 4.948.072 3.259 0 3.668-.014 4.947-.072 4.358-.2 6.78-2.618 6.98-6.98.058-1.28.072-1.688.072-4.948 0-3.259-.014-3.667-.072-4.947-.2-4.358-2.618-6.78-6.98-6.98-1.28-.058-1.688-.072-4.948-.072zm0 5.86c-3.486 0-6.3 2.815-6.3 6.3 0 3.485 2.814 6.3 6.3 6.3 3.485 0 6.3-2.815 6.3-6.3 0-3.485-2.815-6.3-6.3-6.3zm0 10.3c-2.209 0-4-1.791-4-4s1.791-4 4-4 4 1.791 4 4-1.791 4-4 4zm6.406-11.845c-.796 0-1.442.645-1.442 1.44s.646 1.44 1.442 1.44c.795 0 1.441-.645 1.441-1.44s-.646-1.44-1.441-1.44z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg text-gray-700">Instagram</h3>
                <p class="text-gray-500 mt-2">@bdg.kec_ujungberung</p>
            </a>

            <div class="flex flex-col items-center p-6 bg-gray-50 rounded-lg shadow-md">
                <div class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                </div>
                <h3 class="font-semibold text-lg text-gray-700">Telepon</h3>
                <p class="text-gray-500 mt-2">(022) 7800003</p>
            </div>
        </div>
    </div>
</div>
<div class="mt-8 text-center text-gray-500 text-sm">
    <p>Created by
        <a href="https://www.instagram.com/dimassrmdhnn_" target="_blank" rel="noopener noreferrer" class="text-blue-500 hover:text-blue-600 hover:underline font-medium">
            @dimassrmdhnn_
        </a>
    </p>
</div>
@endsection