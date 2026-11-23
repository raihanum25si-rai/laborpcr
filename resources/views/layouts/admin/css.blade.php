<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        background-color: #f4f7fe;
        color: #1e293b;
        overflow-x: hidden;
    }
    .sidebar {
        width: 260px;
        min-height: 100vh;
        background: linear-gradient(180deg, #0b2545 0%, #13315c 100%);
        color: #ffffff;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 1000;
        transition: all 0.3s ease;
    }
    .sidebar-brand {
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }
    .sidebar .nav-link {
        color: rgba(255, 255, 255, 0.78);
        padding: 0.8rem 1.4rem;
        margin: 0.25rem 0.85rem;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .sidebar .nav-link:hover,
    .sidebar .nav-link.active {
        background-color: rgba(255, 255, 255, 0.14);
        color: #ffffff;
    }
    .sidebar-heading {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.45);
        padding: 1.1rem 1.5rem 0.35rem;
        font-weight: 700;
    }
    .main-wrapper {
        margin-left: 260px;
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
    }
    .card-custom {
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(11, 37, 69, 0.05);
        background: #ffffff;
    }
    .lab-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .lab-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(11, 37, 69, 0.12);
    }
    .lab-card img {
        height: 165px;
        object-fit: cover;
        width: 100%;
    }
    @media (max-width: 991.98px) {
        .sidebar { margin-left: -260px; }
        .sidebar.show { margin-left: 0; }
        .main-wrapper { margin-left: 0; }
    }
</style>
