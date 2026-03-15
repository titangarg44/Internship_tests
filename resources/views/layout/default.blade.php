@include('includes.head')
<style>
    :root {
        --figma-green: #00874e;      /* The exact green from your screenshot */
        --figma-green-hover: #006b3e; 
        --figma-text-dark: #1b2432;
    }

    /* 1. Buttons - Based on Figma "States" */
    .btn-primary {
        background-color: var(--figma-green) !important;
        color: white !important;
        padding: 8px 25px !important;
        border-radius: 4px !important;
        font-weight: 600 !important;
        text-transform: none !important; /* "Sign In" not uppercase */
        border: none !important;
        transition: background 0.2s ease;
    }
    .btn-primary:hover {
        background-color: var(--figma-green-hover) !important;
    }

    /* 2. Input Fields - Clean & Sharp */
    .form-input {
        border: 1px solid #e1e1e1 !important;
        border-radius: 3px !important;
        padding: 10px !important;
        width: 100%;
        margin-top: 5px;
        font-weight: 300;
    }
    .form-input:focus {
        border-color: var(--figma-green) !important;
        outline: none;
    }

    /* 3. Links - Subtle & Gray */
    .underline {
        color: #888 !important;
        text-decoration: underline;
        font-size: 0.8rem;
    }

    /* 4. Headings - Match the "Customer Login" style */
    .page-title {
        text-transform: uppercase;
        letter-spacing: 2px;
        color: var(--figma-text-dark);
        border-bottom: 1px solid #eee;
        padding-bottom: 15px;
    }

    /* 5. Validation Messages Requirement */
    .error-msg {
        color: #e3342f;
        font-size: 12px;
        margin-top: 4px;
        display: block;
    }
    <style>
    .error-msg {
        color: #e3342f; /* Red */
        font-size: 0.75rem;
        display: block;
        margin-top: 5px;
        font-weight: 400;
    }
</style>
</style>
<body>
    @include('includes.header')
        <main class="page-main">
            @yield('content')
        </main>
    @include('includes.footer')
</body>
</html>
