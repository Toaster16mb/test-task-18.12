<template>
  <table class="table table-bordered">
    <thead>
    <tr>
      <th>
        id
      </th>
      <th>
        Заголовок
      </th>
      <th>
        Текст
      </th>
      <th>
        Действия
      </th>
    </tr>
    </thead>
    <tbody>
    <tr v-for="n in notes" :key="n.id">
      <td>
        {{ n.id }}
      </td>
      <td>
        {{ n.title }}
      </td>
      <td>
        {{ n.content }}
      </td>
      <td>
        <div class="d-flex gap-2">
          <button @click="edit(n)" class="btn btn-outline-info">✏️</button>
          <button @click="remove(n.id)" class="btn btn-outline-danger">🗑</button>
        </div>
      </td>
    </tr>
    </tbody>
  </table>
</template>

<script setup>
import { defineProps } from 'vue';

const props = defineProps({
  notes: Array,
  edit: Function,
  remove: Function,
});
</script>
