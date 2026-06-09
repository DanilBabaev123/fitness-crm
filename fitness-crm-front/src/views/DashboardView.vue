<template>

    <div class="page">

        <h1 class="page-title">
            Dashboard
        </h1>

        <div class="stats">

            <div class="card stat-card">
                <span>Клиенты</span>
                <h2>143</h2>
            </div>

            <div class="card stat-card">
                <span>Активные абонементы</span>
                <h2>97</h2>
            </div>

            <div class="card stat-card">
                <span>Посещений сегодня</span>
                <h2>24</h2>
            </div>

            <div class="card stat-card">
                <span>Доход месяца</span>
                <h2>387 000 ₽</h2>
            </div>

        </div>

        <div class="card chart-card">

            <h3>Активность клуба</h3>

            <p>
                Здесь позже будет график посещений.
            </p>

        </div>

    </div>

</template>

<style scoped>
.stats {
    display: grid;

    grid-template-columns:
        repeat(auto-fit, minmax(280px, 1fr));

    gap: 24px;

    margin-bottom: 32px;
}

.stat-card {
    transition: 0.2s;
}

.stat-card:hover {
    transform: translateY(-2px);
}

.stat-card span {
    display: inline-block;

    padding: 6px 12px;

    border-radius: 999px;

    background: rgba(140,168,124,.12);

    border: 1px solid rgba(140,168,124,.25);

    color: var(--accent);

    font-size: 14px;

    margin-bottom: 16px;
}

.stat-card h2 {
    font-size: 38px;

    font-weight: 700;
}

.chart-card {
    min-height: 350px;

    display: flex;

    flex-direction: column;

    gap: 16px;
}

.chart-card h3 {
    display: inline-block;

    width: fit-content;

    padding: 8px 14px;

    border-radius: 12px;

    border: 1px solid var(--border);

    background: #fafaf8;
}

.chart-card p {
    color: var(--text-secondary);
}
</style>
