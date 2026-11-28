@extends('layouts.app')

@section('title', 'Portofolio — Aulia Putri Nur Kurniawan, S.Tr.Kes. | Promosi Kesehatan')
@section('description', 'Portofolio akademik & profesional Aulia Putri Nur Kurniawan, S.Tr.Kes. — lulusan D-IV Promosi Kesehatan Poltekkes Kemenkes Bandung dengan pengalaman praktik di Dinas Kesehatan, rumah sakit, dan puskesmas.')

@section('content')

    @include('sections.hero')
    @include('sections.stats')
    @include('sections.marquee')
    @include('sections.about')
    @include('sections.skills')
    @include('sections.experience')
    @include('sections.organization')
    @include('sections.works')
    @include('sections.gallery')
    @include('sections.design')
    @include('sections.contact')

@endsection
