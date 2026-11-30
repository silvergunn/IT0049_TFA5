@extends('layouts.app')

@section('content')
    <section class="page-header">
        <span class="eyebrow">About the project</span>

        <h1>Simple foundations for a Laravel POS workspace.</h1>

        <p>
            SimplePOS is a four-page Laravel application demonstrating routes,
            controllers, static array data, Blade templates, and reusable layouts.
        </p>
    </section>

    <section class="about-grid">
        <article class="content-card">
            <span class="card-number">01</span>
            <h2>Purpose</h2>

            <p>
                The application provides a clean starting point for organizing
                customer and staff account information in a retail environment.
            </p>
        </article>

        <article class="content-card">
            <span class="card-number">02</span>
            <h2>Laravel MVC</h2>

            <p>
                Routes receive requests, controllers prepare the information,
                and Blade views display the resulting pages.
            </p>
        </article>

        <article class="content-card">
            <span class="card-number">03</span>
            <h2>Current Data</h2>

            <p>
                Customer and user records currently come from static PHP arrays,
                as required for this activity.
            </p>
        </article>
    </section>
@endsection