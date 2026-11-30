@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="hero-content">
            <span class="eyebrow">Laravel POS Foundations</span>

            <h1>A clear workspace for everyday retail records.</h1>

            <p class="hero-description">
                SimplePOS organizes customer and staff account information
                using Laravel routes, controllers, and Blade views.
            </p>

            <div class="hero-actions">
                <a
                    href="{{ route('customers.index') }}"
                    class="btn btn-primary"
                >
                    Browse customers
                </a>

                <a
                    href="{{ route('users.index') }}"
                    class="btn btn-secondary"
                >
                    View user accounts
                </a>
            </div>
        </div>

        <aside class="overview-card">
            <span class="card-label">Workspace overview</span>

            <div class="overview-item">
                <span class="overview-icon">C</span>

                <div>
                    <strong>Customer Accounts</strong>
                    <small>Five sample customer records</small>
                </div>
            </div>

            <div class="overview-item">
                <span class="overview-icon">U</span>

                <div>
                    <strong>User Accounts</strong>
                    <small>Five sample staff records</small>
                </div>
            </div>

            <div class="system-status">
                <span class="status-dot"></span>
                Laravel application running
            </div>
        </aside>
    </section>

    <section class="feature-section">
        <div class="section-heading">
            <span class="eyebrow">Application structure</span>
            <h2>Four connected pages built with Laravel MVC</h2>

            <p>
                Each page has a clear responsibility while sharing one
                consistent layout and navigation system.
            </p>
        </div>

        <div class="feature-grid">
            <article class="feature-card">
                <span>01</span>
                <h3>Routes</h3>
                <p>Routes connect each URL to the correct controller method.</p>
            </article>

            <article class="feature-card">
                <span>02</span>
                <h3>Controllers</h3>
                <p>Controllers prepare page information and static array data.</p>
            </article>

            <article class="feature-card">
                <span>03</span>
                <h3>Blade Views</h3>
                <p>Blade templates present the information to application users.</p>
            </article>
        </div>
    </section>
@endsection