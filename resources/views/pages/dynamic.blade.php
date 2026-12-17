@extends('layouts.app')

@section('meta_title', $metaTitle)
@section('meta_description', $metaDesc)
@section('canonical', '/' . ltrim($page->slug, '/'))

@section('content')
    @foreach($page->activeSections as $ps)
        @php
            $data = $ps->resolved_data;
            $customClass = trim($ps->custom_class ?? '');
            $customId = trim($ps->custom_id ?? '');
            $hasWrapper = $customClass || $customId;
        @endphp
        @if($hasWrapper)
        <div @if($customId) id="{{ $customId }}" @endif @if($customClass) class="{{ $customClass }}" @endif>
        @endif
        @switch($ps->section_type)
            @case('hero')         @include('sections.hero') @break
            @case('search')       @include('sections.search') @break
            @case('trust-row')    @include('sections.trust-row') @break
            @case('services')     @include('sections.services') @break
            @case('destinations') @include('sections.destinations') @break
            @case('offers')       @include('sections.offers') @break
            @case('support')      @include('sections.support') @break
            @case('payment')      @include('sections.payment') @break
            @case('reviews')      @include('sections.reviews') @break
            @case('blog-preview') @include('sections.blog-preview') @break
            @case('faq')          @include('sections.faq') @break
            @case('page-hero')    @include('sections.page-hero') @break
            @case('features')     @include('sections.features') @break
            @case('process')      @include('sections.process') @break
            @case('inner-search') @include('sections.inner-search') @break
            @case('journey-grid') @include('sections.journey-grid') @break
            @case('destinations-list') @include('sections.destinations-list') @break
            @case('location-intro')    @include('sections.location-intro') @break
            @case('packages')     @include('sections.packages') @break
            @case('proposal-cards') @include('sections.proposal-cards') @break
            @case('itinerary-days') @include('sections.itinerary-days') @break
            @case('split-list')     @include('sections.split-list') @break
            @case('rich-text')    @include('sections.rich-text') @break
            @case('contact')      @include('sections.contact') @break
            @case('cta-banner')   @include('sections.cta-banner') @break
            @case('about-story')  @include('sections.about-story') @break
            @case('guide-intro')  @include('sections.guide-intro') @break
            @case('breadcrumbs')
                <x-breadcrumbs :crumbs="$data['crumbs'] ?? []" />
            @break
        @endswitch
        @if($hasWrapper)
        </div>
        @endif
    @endforeach
@endsection
