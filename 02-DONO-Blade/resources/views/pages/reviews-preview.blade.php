{-- DONO frontend-only Laravel Blade conversion: reviews-preview.html --}
@extends('layouts.app')

@section('title', 'DONO | Product Reviews Preview')
@section('body_class', '')

@section('head')
<link
            rel="stylesheet"
            href="/assets/css/global.css"
        />

        <link
            rel="stylesheet"
            href="/assets/css/pages/product-reviews.css"
        />

        <style>
            body {
                margin: 0;
                padding: 40px 20px;
                background: #f8f9f6;
            }

            .reviews-preview-container {
                max-width: 980px;
                margin: auto;
                padding: 36px;
                border: 1px solid #e4e8e2;
                border-radius: 20px;
                background: #ffffff;
            }

            @media (max-width: 600px) {
                body {
                    padding: 12px;
                }

                .reviews-preview-container {
                    padding: 20px;
                }
            }
        </style>
    <link rel="stylesheet" href="/assets/css/customer-shell.css">
<link rel="stylesheet" href="/assets/css/customer-theme.css">

<link rel="stylesheet" href="/assets/css/customer-product-reference.css">
@endsection

@section('content')
<main class="reviews-preview-container">
            <div id="productReviewsMount"></div>
        </main>
@endsection
