<template>
<div class="container">
<select v-model="filter" @change="fetchItems" class="form-select w-25 mb-3">
<option value="">All</option>
<option value="active">Active</option>
<option value="inactive">Inactive</option>
</select>
<button class="btn btn-success position-absolute top-0 end-0" @click="create" >Create New Item</button>


<table class="table">
    <tr><th>UUID</th><th>Name</th><th>Code</th><th>Status</th><th>Description</th></tr>
<tr v-for="item in items" :key="item.uuid">
<td>{{ item.uuid }}</td>
<td>{{ item.name }}</td>
<td>{{ item.code }}</td>
<td>{{ item.status }}</td>
<td>{{ item.description }}</td>
<td>
    <button class="btn btn-sm btn-primary" @click="edit(item)">Edit</button>
    <button class="btn btn-sm btn-danger" @click="remove(item.uuid)">Delete</button>
</td>
</tr>
</table>


<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <label>Name:</label>
                <input v-model="form.name" class="form-control mb-2">
                <label>Code:</label>
                <input type="text" v-model="form.code" class="form-control mb-2">
                <label>Status:</label>
                <select v-model="form.status" class="form-select mb-2">
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                <label>Description:</label>
                <textarea v-model="form.description" class="form-control"></textarea>
                <button class="btn btn-success mt-2" @click="save">Save</button>
            </div>
        </div>
    </div>
</div>
</div>
</template>


<script>
import { Modal } from 'bootstrap'


export default {
data() {
return { items: [], form: {}, modal: null, filter: '' }
},
mounted() {
this.modal = new Modal(document.getElementById('editModal'))
this.fetchItems()
},
methods: {
fetchItems() {
this.$axios.get('/api/items', { params: { status: this.filter } })
.then(r => this.items = r.data)
},
edit(item) {
this.form = { ...item }
this.modal.show()
},
 create() {
    this.form = { name: '', description: '', code: '', status: '' } // empty form
    this.modal.show()
  },
save() {
  if (this.form.uuid) {
    // Edit existing item
    this.$axios.put(`/api/items/${this.form.uuid}`, this.form)
      .then(() => {
        this.modal.hide()
        this.fetchItems()
      })
      .catch(err => {
        alert('Save failed')
      })
  } else {
    // Create new item
    this.$axios.post(`/api/items`, this.form)  // <-- POST for create
      .then(() => {
        this.modal.hide()
        this.fetchItems()
      })
      .catch(err => {
        alert('Save failed')
      })
  }
},
 remove(uuid) {
    if (confirm('Are you sure you want to delete this item?')) {
      this.$axios.delete(`/api/items/${uuid}`)
        .then(() => this.fetchItems())
        .catch(err => alert('Delete failed'))
    }
  }
}
}
</script>