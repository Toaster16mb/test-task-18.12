<template>
  <div class="layout">
    <h1 class="mx-4 text-center">
      Заметки
    </h1>

    <notes-table :notes="notes" :edit="edit" :remove="remove"></notes-table>

    <form class="mt-4">
      <input v-model="form.title" placeholder="Заголовок" class="form-control" />
      <textarea v-model="form.content" placeholder="Текст" class="form-control"></textarea>
      <button @click="save" class="form-control btn btn-primary" type="button">Сохранить</button>
      <button v-if="form.id" @click="cancelEdit" class="form-control btn btn-danger" type="button">Отменить редактирование</button>
    </form>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'
import NotesTable from "./components/NotesTable.vue";

const notes = ref([])
const form = ref({ id: null, title: '', content: '' })

const load = async () => {
  notes.value = (await axios.get('http://localhost:8080/notes').catch(e => alert("Произошла ошибка. Попробуйте повторить через минуту")))?.data
}

const save = async () => {
  if (form.value.id) {
    await axios.put(`http://localhost:8080/notes/${form.value.id}`, form.value).catch(e => alert("Произошла ошибка. Попробуйте повторить через минуту"))
  } else {
    await axios.post('http://localhost:8080/notes', form.value).catch(e => alert("Произошла ошибка. Попробуйте повторить через минуту"))
  }
  form.value = { id: null, title: '', content: '' }
  load()
}

const cancelEdit = () => form.value = { id: null, title: '', content: '' }

const edit = (note) => form.value = { ...note }
const remove = async (id) => {
  if (confirm(`Вы уверены, что хотите удалить запись #${id}?`))
  await axios.delete(`http://localhost:8080/notes/${id}`)
  load()
}

onMounted(load)
</script>

<style scoped>
table {
  width: 720px;
  max-width: 100%;
  margin: 0 auto;
}
form {
  width: 100%;
  max-width: 480px;
  display: flex;
  flex-direction: column;
  gap: 10px;
  margin: 0 auto;
}
</style>
