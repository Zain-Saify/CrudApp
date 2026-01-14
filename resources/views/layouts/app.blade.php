<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- CSRF for Axios -->

    <title>{{ config('app.name', 'Laravel Vue App') }}</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BootstrapVue CSS -->
    <link type="text/css" rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-vue@2.23.3/dist/bootstrap-vue.min.css"/>

    <!-- Optional custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div id="app" class="container mt-5">
        <h1 class="mb-4">Records Management</h1>

        <!-- Conditional Records List -->
        <div v-if="records.length > 0">
            <b-table striped hover :items="records" :fields="['id','name','description','code','status']">
                <template #cell(actions)="row">
                    <b-button size="sm" variant="primary" @click="editRecord(row.item)">Edit</b-button>
                </template>
            </b-table>
        </div>
        <div v-else>
            <p class="text-muted">No records found.</p>
        </div>

        <!-- Edit Modal -->
        <b-modal v-model="showModal" title="Edit Record" hide-footer>
            <form @submit.prevent="saveRecord">
                <div class="mb-3">
                    <label for="name" class="form-label">Name:</label>
                    <input type="text" id="name" class="form-control" v-model="selectedRecord.name" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description:</label>
                    <input type="text" id="description" class="form-control" v-model="selectedRecord.description" required>
                </div>
                <div class="mb-3">
                    <label for="code" class="form-label">Code:</label>
                    <input type="text" id="code" class="form-control" v-model="selectedRecord.code" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status:</label>
                    <input type="text" id="status" class="form-control" v-model="selectedRecord.status" required>
                </div>
                <div class="text-end">
                    <b-button variant="secondary" @click="showModal=false">Cancel</b-button>
                    <b-button variant="success" @click="saveRecord()" type="submit">Save</b-button>
                </div>
            </form>
        </b-modal>
    </div>

    <!-- Vue JS -->
    <script src="https://cdn.jsdelivr.net/npm/vue@2.7.14/dist/vue.js">
    axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

</script>
    <!-- Axios -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <!-- BootstrapVue JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-vue@2.23.3/dist/bootstrap-vue.min.js"></script>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Set CSRF token for Axios
        axios.defaults.headers.common['X-CSRF-TOKEN'] = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        new Vue({
            el: '#app',
            data: {
                records: @json($records ?? []), // Pass from Laravel controller
                selectedRecord: {},
                showModal: false,
            },
            methods: {
                Savefunc(){
                    console.log("KUKU FM");
                },
                editRecord(record) {
                    this.selectedRecord = {...record}; // clone object
                    this.showModal = true;
                },
                saveRecord() {
                   // axios.post('/records/' + this.selectedRecord.id, this.selectedRecord)
                      axios.post('/items')
                        .then(response => {
                            // Update local records list
                            const index = this.records.findIndex(r => r.id === this.selectedRecord.id);
                            if (index !== -1) {
                                this.records.splice(index, 1, response.data);
                            }
                            this.showModal = false;
                        })
                        .catch(error => {
                            console.error(error);
                            alert('Failed to save record.');
                        });
                }
            }
        });
    </script>
</body>
</html>
