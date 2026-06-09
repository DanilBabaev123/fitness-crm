<template>

    <div class="page">

        <h1 class="page-title">
            Абонементы
        </h1>

        <div class="card">

            <table>

                <thead>

                    <tr>
                        <th>Клиент</th>
                        <th>Тариф</th>
                        <th>Окончание</th>
                        <th>Статус</th>
                    </tr>

                </thead>

                <tbody>

                    <tr>
                        <td>Иван Иванов</td>
                        <td>12 занятий</td>
                        <td>15.07.2026</td>
                        <td>Активен</td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

</template>
<style scoped>
.plans {
    display: grid;

    grid-template-columns:
        repeat(auto-fit, minmax(280px, 1fr));

    gap: 24px;
}

.plan {
    transition: .2s;
}

.plan:hover {
    transform: translateY(-3px);
}

.plan h3 {
    display: inline-block;

    padding: 8px 14px;

    border-radius: 12px;

    border: 1px solid var(--border);

    background: #fafaf8;

    margin-bottom: 16px;
}

.plan h2 {
    font-size: 34px;

    margin-bottom: 12px;
}

.plan p {
    display: inline-block;

    padding: 8px 14px;

    border-radius: 999px;

    background: rgba(140,168,124,.12);

    border: 1px solid rgba(140,168,124,.25);

    color: var(--accent);
}
</style>
