<template>

    <div class="page">

        <div class="top">

            <h1 class="page-title">
                Клиенты
            </h1>

            <button class="btn btn-primary">
                Добавить клиента
            </button>

        </div>

        <div class="card">

            <input
                class="input"
                placeholder="Поиск клиента..."
            >

        </div>

        <div class="clients">

            <div class="card client">

                <h3>Иван Иванов</h3>

                <p>
                    +79991234567
                </p>

                <span>
                    Активный абонемент
                </span>

            </div>

            <div class="card client">

                <h3>Анна Петрова</h3>

                <p>
                    +79995556677
                </p>

                <span>
                    12 занятий
                </span>

            </div>

        </div>

    </div>

</template>

<style scoped>
.top {
    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 24px;
}

.clients {
    display: grid;

    grid-template-columns:
        repeat(auto-fill, minmax(320px, 1fr));

    gap: 24px;

    margin-top: 24px;
}

.client {
    transition: .2s;
}

.client:hover {
    transform: translateY(-2px);
}

.client h3 {
    display: inline-block;

    padding: 8px 14px;

    border-radius: 12px;

    background: #fafaf8;

    border: 1px solid var(--border);

    margin-bottom: 12px;
}

.client p {
    display: inline-block;

    padding: 8px 14px;

    border-radius: 12px;

    background: #fafaf8;

    border: 1px solid var(--border);

    color: var(--text-secondary);

    margin-bottom: 12px;
}

.client span {
    display: inline-block;

    padding: 8px 14px;

    border-radius: 999px;

    background: rgba(140,168,124,.12);

    border: 1px solid rgba(140,168,124,.25);

    color: var(--accent);
}
</style>
