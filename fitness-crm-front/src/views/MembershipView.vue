<template>

  <div>

    <h1 class="page-title">
      Абонементы
    </h1>

    <div class="card">

      <table>

        <thead>
          <tr>
            <th>Клиент</th>
            <th>Тип</th>
            <th>Начало</th>
            <th>Окончание</th>
          </tr>
        </thead>

      </table>

    </div>

  </div>

</template>
<style scoped>
table {
    width: 100%;

    border-collapse: collapse;
}

thead {
    border-bottom: 1px solid var(--border);
}

th {
    padding: 18px;

    text-align: left;

    color: var(--text-secondary);

    font-weight: 600;
}

td {
    padding: 20px 18px;
}

tbody tr {
    transition: .2s;
}

tbody tr:hover {
    background: #fafaf8;
}

td:last-child {
    color: var(--accent);

    font-weight: 600;
}
</style>
