<template>
    <div class="layout">

        <header class="header">

            <div class="logo">
                Fitness CRM
            </div>

            <nav>

                <RouterLink to="/dashboard">
                    Dashboard
                </RouterLink>

                <RouterLink to="/clients">
                    Клиенты
                </RouterLink>

                <RouterLink to="/memberships">
                    Абонементы
                </RouterLink>

                <RouterLink to="/membership-types">
                    Тарифы
                </RouterLink>

            </nav>

        </header>

        <main class="content">
            <RouterView />
        </main>

    </div>
</template>

<style scoped>
.layout {
    min-height: 100vh;
}

.header {
    height: 72px;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 0 40px;

    background: rgba(255,255,255,0.7);

    backdrop-filter: blur(20px);

    border-bottom: 1px solid #e7e8e4;

    position: sticky;

    top: 0;

    z-index: 100;
}

.logo {
    font-size: 22px;
    font-weight: 700;
}

nav a {
    padding: 10px 16px;

    border-radius: 12px;

    border: 1px solid transparent;

    transition: .2s;
}

nav a:hover {
    background: white;

    border-color: var(--border);
}

.router-link-active {
    background: white;

    border: 1px solid var(--border);

    color: var(--accent);
}
.content {
    padding: 40px;
}
</style>
