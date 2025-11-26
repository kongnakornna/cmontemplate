<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Dashboard - Tabler</title>
    <!-- CSS INCLUDES -->
    <link href="./dist/css/tabler.css?1747120877" rel="stylesheet" />
    <link href="./dist/css/tabler-flags.css?1747120877" rel="stylesheet" />
    <link href="./dist/css/tabler-payments.css?1747120877" rel="stylesheet" />
    <link href="./dist/css/tabler-vendors.css?1747120877" rel="stylesheet" />
    <link href="./dist/css/demo.css?1747120877" rel="stylesheet" />
    <link href="./libs/jsvectormap/dist/js-jsvectormap.css?1747120877" rel="stylesheet" />
    <style>
    @import url('https://rsms.me/inter/inter.css');

    :root {
        --tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
    }

    body {
        font-feature-settings: "cv03", "cv04", "cv11";
    }

    /* Drag and Drop Styles */
    .card-body .card {
        cursor: move;
        transition: all 0.3s ease;
    }

    .card-body .card.dragging {
        opacity: 0.5;
    }

    .card-body .card.drag-over {
        border: 2px dashed #206bc4;
    }
    </style>
</head>

<body>
    <script src="./dist/js/demo-theme.min.js?1747120877"></script>
    <div class="page">
        <!-- Sidebar -->
        <aside class="navbar navbar-vertical navbar-expand-lg" data-bs-theme="dark">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu"
                    aria-controls="sidebar-menu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <h1 class="navbar-brand navbar-brand-autodark">
                    <a href=".">
                        <img src="./static/logo.svg" width="110" height="32" alt="Tabler" class="navbar-brand-image">
                    </a>
                </h1>
                <div class="navbar-nav flex-row d-lg-none">
                    <div class="nav-item d-none d-lg-flex me-3">
                        <div class="btn-list">
                            <a href="https://github.com/tabler/tabler" class="btn" target="_blank" rel="noreferrer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M9 19c-4.3 1.4 -4.3 -2.5 -6 -3m12 5v-3.5c0 -1 .1 -1.4 -.5 -2c2.8 -.3 5.5 -1.4 5.5 -6a4.6 4.6 0 0 0 -1.3 -3.2a4.2 4.2 0 0 0 -.1 -3.2s-1.1 -.3 -3.5 1.3a12.3 12.3 0 0 0 -6.2 0c-2.4 -1.6 -3.5 -1.3 -3.5 -1.3a4.2 4.2 0 0 0 -.1 3.2a4.6 4.6 0 0 0 -1.3 3.2c0 4.6 2.7 5.7 5.5 6c-.6 .6 -.6 1.2 -.5 2v3.5" />
                                </svg>
                                Source code
                            </a>
                        </div>
                    </div>
                    <div class="d-none d-lg-flex">
                        <a href="?theme=dark" class="nav-link px-0 hide-theme-dark" title="Enable dark mode"
                            data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path
                                    d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z" />
                            </svg>
                        </a>
                        <a href="?theme=light" class="nav-link px-0 hide-theme-light" title="Enable light mode"
                            data-bs-toggle="tooltip" data-bs-placement="bottom">
                            <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 12m-4 0a4 4 0 1 0 8 0a4 4 0 1 0 -8 0" />
                                <path
                                    d="M3 12h1m8 -9v1m8 8h1m-9 8v1m-6.4 -15.4l.7 .7m12.1 -.7l-.7 .7m0 11.4l.7 .7m-12.1 -.7l-.7 .7" />
                            </svg>
                        </a>
                        <div class="nav-item dropdown d-none d-md-flex me-3">
                            <a href="#" class="nav-link px-0" data-bs-toggle="dropdown" tabindex="-1"
                                aria-label="Show notifications">
                                <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                    <path
                                        d="M10 5a2 2 0 1 1 4 0a7 7 0 0 1 4 6v3a4 4 0 0 0 2 3h-16a4 4 0 0 0 2 -3v-3a7 7 0 0 1 4 -6" />
                                    <path d="M9 17v1a3 3 0 0 0 6 0v-1" />
                                </svg>
                                <span class="badge bg-red"></span>
                            </a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown"
                            aria-label="Open user menu">
                            <span class="avatar avatar-sm"
                                style="background-image: url(./static/avatars/000m.jpg)"></span>
                            <div class="d-none d-xl-block ps-2">
                                <div>Paweł Kuna</div>
                                <div class="mt-1 small text-secondary">UI Designer</div>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        <li class="nav-item">
                            <a class="nav-link" href="./">
                                <span class="nav-link-icon d-md-none d-lg-inline-block">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                        <path
                                            d="M5 12l-2 0l9 -9l9 9l-2 0l0 7a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2l0 -7z" />
                                        <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6" />
                                    </svg>
                                </span>
                                <span class="nav-link-title">Home</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>

        <!-- Page Wrapper -->
        <div class="page-wrapper">
            <!-- Page header -->
            <div class="page-header d-print-none">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <div class="page-pretitle">Overview</div>
                            <h2 class="page-title">Dashboard</h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page body -->
            <div class="page-body">
                <div class="container-xl">
                    <div class="row row-deck row-cards">
                        <!-- Card Body with ID for Drag and Drop -->
                        <div class="card-body" id="card-body">
                            <!-- Cards will be dynamically loaded here from cardorder.json -->
                        </div>
                    </div>
                </div>
            </div>

            <footer class="footer footer-transparent d-print-none">
                <div class="container-xl">
                    <div class="row text-center align-items-center flex-row-reverse">
                        <div class="col-lg-auto ms-lg-auto">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item"><a href="https://tabler.io/docs" target="_blank"
                                        class="link-secondary" rel="noopener">Documentation</a></li>
                            </ul>
                        </div>
                        <div class="col-12 col-lg-auto mt-3 mt-lg-0">
                            <ul class="list-inline list-inline-dots mb-0">
                                <li class="list-inline-item">
                                    Copyright &copy; 2025
                                    <a href="." class="link-secondary">Tabler</a>.
                                    All rights reserved.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- jQuery UI for Drag and Drop -->
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <!-- Tabler Core -->
    <script src="./dist/js/tabler.min.js?1747120877" defer></script>
    <script src="./dist/js/demo.min.js?1747120877" defer></script>

    <!-- Hootsuite Grid Library -->
    <script src="https://cdn.jsdelivr.net/npm/gridlist@0.4.0/dist/gridList.min.js"></script>

    <script>
    // Card data structure and management
    let cardsData = [];

    // Load cards from cardorder.json
    async function loadCardsFromJSON() {
        try {
            const response = await fetch('cardorder.json');
            if (!response.ok) {
                console.warn('cardorder.json not found, using default cards');
                return getDefaultCards();
            }
            const data = await response.json();
            return data.cards || [];
        } catch (error) {
            console.error('Error loading cardorder.json:', error);
            return getDefaultCards();
        }
    }

    // Default cards if JSON doesn't exist
    function getDefaultCards() {
        return [{
                id: 'card-1',
                title: 'Development Activity',
                content: '<div class="col-md-6 col-lg-3"><div class="card"><div class="card-body"><div class="d-flex align-items-center"><div class="subheader">Sales</div><div class="ms-auto lh-1"><div class="dropdown"><a class="dropdown-toggle text-secondary" href="#" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Last 7 days</a></div></div></div><div class="h1 mb-3">75%</div><div class="d-flex mb-2"><div>Conversion rate</div></div><div class="progress progress-sm"><div class="progress-bar bg-primary" style="width: 75%" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100" aria-label="75% Complete"><span class="visually-hidden">75% Complete</span></div></div></div></div></div>',
                position: 0
            },
            {
                id: 'card-2',
                title: 'Revenue',
                content: '<div class="col-md-6 col-lg-3"><div class="card"><div class="card-body"><div class="d-flex align-items-center"><div class="subheader">Revenue</div></div><div class="h1 mb-3">$850</div><div class="d-flex mb-2"><div>This month</div></div></div></div></div>',
                position: 1
            },
            {
                id: 'card-3',
                title: 'New Clients',
                content: '<div class="col-md-6 col-lg-3"><div class="card"><div class="card-body"><div class="d-flex align-items-center"><div class="subheader">New clients</div></div><div class="h1 mb-3">6,782</div><div class="d-flex mb-2"><div>This week</div></div></div></div></div>',
                position: 2
            },
            {
                id: 'card-4',
                title: 'Active Users',
                content: '<div class="col-md-6 col-lg-3"><div class="card"><div class="card-body"><div class="d-flex align-items-center"><div class="subheader">Active users</div></div><div class="h1 mb-3">2,986</div><div class="d-flex mb-2"><div>Online now</div></div></div></div></div>',
                position: 3
            }
        ];
    }

    // Render cards in the container
    function renderCards(cards) {
        const container = document.getElementById('card-body');
        container.innerHTML = '';

        // Sort cards by position
        cards.sort((a, b) => a.position - b.position);

        cards.forEach((card, index) => {
            const cardElement = document.createElement('div');
            cardElement.className = 'card-item';
            cardElement.dataset.id = card.id;
            cardElement.dataset.position = card.position;
            cardElement.draggable = true;
            cardElement.innerHTML = card.content;
            container.appendChild(cardElement);
        });

        initDragAndDrop();
    }

    // Initialize drag and drop functionality
    function initDragAndDrop() {
        const cards = document.querySelectorAll('#card-body .card-item');
        let draggedElement = null;

        cards.forEach(card => {
            // Drag start
            card.addEventListener('dragstart', function(e) {
                draggedElement = this;
                this.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', this.innerHTML);
            });

            // Drag end
            card.addEventListener('dragend', function(e) {
                this.classList.remove('dragging');

                // Remove all drag-over classes
                cards.forEach(c => c.classList.remove('drag-over'));

                // Update positions and save
                updateCardPositions();
            });

            // Drag over
            card.addEventListener('dragover', function(e) {
                if (e.preventDefault) {
                    e.preventDefault();
                }
                e.dataTransfer.dropEffect = 'move';

                const afterElement = getDragAfterElement(this.parentElement, e.clientY);
                if (afterElement == null) {
                    this.parentElement.appendChild(draggedElement);
                } else {
                    this.parentElement.insertBefore(draggedElement, afterElement);
                }

                return false;
            });

            // Drag enter
            card.addEventListener('dragenter', function(e) {
                this.classList.add('drag-over');
            });

            // Drag leave
            card.addEventListener('dragleave', function(e) {
                this.classList.remove('drag-over');
            });

            // Drop
            card.addEventListener('drop', function(e) {
                if (e.stopPropagation) {
                    e.stopPropagation();
                }
                return false;
            });
        });
    }

    // Get element after dragged position
    function getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('.card-item:not(.dragging)')];

        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;

            if (offset < 0 && offset > closest.offset) {
                return {
                    offset: offset,
                    element: child
                };
            } else {
                return closest;
            }
        }, {
            offset: Number.NEGATIVE_INFINITY
        }).element;
    }

    // Update card positions after drag
    function updateCardPositions() {
        const container = document.getElementById('card-body');
        const cards = container.querySelectorAll('.card-item');
        const newOrder = [];

        cards.forEach((card, index) => {
            const cardId = card.dataset.id;
            const cardData = cardsData.find(c => c.id === cardId);
            if (cardData) {
                cardData.position = index;
                newOrder.push(cardData);
            }
        });

        cardsData = newOrder;
        saveCardOrder();
    }

    // Save card order to server/file
    async function saveCardOrder() {
        try {
            const response = await fetch('/api/save-cardorder', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    cards: cardsData
                })
            });

            if (response.ok) {
                console.log('Card order saved successfully');
            } else {
                console.error('Failed to save card order');
            }
        } catch (error) {
            console.error('Error saving card order:', error);
            // Fallback: save to localStorage
            localStorage.setItem('cardorder', JSON.stringify({
                cards: cardsData
            }));
            console.log('Card order saved to localStorage');
        }
    }

    // Initialize on page load
    async function init() {
        cardsData = await loadCardsFromJSON();
        renderCards(cardsData);
    }

    // Run when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    </script>
</body>

</html>