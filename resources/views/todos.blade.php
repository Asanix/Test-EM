<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ToDo List</title>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col items-center py-10">

<h1 class="text-3xl font-bold mb-6">ToDo List</h1>

<ul id="todo-list" class="w-full max-w-xl space-y-4"></ul>

<!-- Modal Detail -->
<div id="detail-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-96">
        <h2 class="text-xl font-bold mb-4">ToDo Detail</h2>
        <p id="detail-title" class="mb-2"></p>
        <p id="detail-description" class="mb-2"></p>
        <p id="detail-status" class="mb-4"></p>
        <button id="detail-close" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Close</button>
    </div>
</div>

<!-- Modal Update -->
<div id="update-modal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 w-96">
        <h2 class="text-xl font-bold mb-4">Update ToDo</h2>
        <input type="text" id="modal-title" class="w-full border rounded p-2 mb-2" placeholder="Title" />
        <textarea id="modal-description" class="w-full border rounded p-2 mb-2" placeholder="Description"></textarea>
        <select id="modal-status" class="w-full border rounded p-2 mb-4">
            <option value="pending">Pending ⏳</option>
            <option value="done">Done ✅</option>
            <option value="not done">Not Done ❌</option>
        </select>
        <div class="flex justify-end space-x-2">
            <button id="modal-save" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Save</button>
            <button id="modal-cancel" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400">Cancel</button>
        </div>
    </div>
</div>

<script>
    const list = document.getElementById('todo-list');
    const detailModal = document.getElementById('detail-modal');
    const detailTitle = document.getElementById('detail-title');
    const detailDescription = document.getElementById('detail-description');
    const detailStatus = document.getElementById('detail-status');
    const detailClose = document.getElementById('detail-close');

    const updateModal = document.getElementById('update-modal');
    const modalTitle = document.getElementById('modal-title');
    const modalDescription = document.getElementById('modal-description');
    const modalStatus = document.getElementById('modal-status');
    let currentTodoId = null;

    // Load all todos
    function loadTodos() {
        list.innerHTML = '';
        axios.get('/api/todos').then(response => {
            response.data.forEach(todo => {
                const li = document.createElement('li');
                li.className = "bg-white shadow-md rounded-lg p-4 relative hover:bg-gray-50 transition";

                li.innerHTML = `
                <div class="absolute top-2 right-2 space-x-2">
                    <button class="update-btn bg-blue-500 text-white px-2 py-1 rounded hover:bg-blue-600">Update</button>
                    <button class="delete-btn bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Delete</button>
                </div>
                <h2 class="text-xl font-semibold">${todo.title}</h2>
                <p class="text-gray-700">${todo.description}</p>
                <span class="text-sm font-medium ${
                    todo.status === 'done' ? 'text-green-600' :
                        todo.status === 'pending' ? 'text-yellow-500' :
                            'text-red-500'
                }">
                    ${todo.status === 'done' ? 'Done ✅' :
                    todo.status === 'pending' ? 'Pending ⏳' :
                        'Not Done ❌'}
                </span>
            `;

                // Click to show detail modal
                li.addEventListener('click', (e) => {
                    if (e.target.classList.contains('update-btn') || e.target.classList.contains('delete-btn')) return;
                    detailTitle.textContent = `Title: ${todo.title}`;
                    detailDescription.textContent = `Description: ${todo.description}`;
                    detailStatus.textContent = `Status: ${todo.status}`;
                    detailModal.classList.remove('hidden');
                    detailModal.classList.add('flex');
                });

                // Delete
                li.querySelector('.delete-btn').addEventListener('click', (e) => {
                    e.stopPropagation();
                    axios.delete(`/api/todos/${todo.id}`).then(() => loadTodos());
                });

                // Update
                li.querySelector('.update-btn').addEventListener('click', (e) => {
                    e.stopPropagation();
                    currentTodoId = todo.id;
                    modalTitle.value = todo.title;
                    modalDescription.value = todo.description;
                    modalStatus.value = todo.status;
                    updateModal.classList.remove('hidden');
                    updateModal.classList.add('flex');
                });

                list.appendChild(li);
            });
        });
    }

    // Close modals
    detailClose.addEventListener('click', () => detailModal.classList.add('hidden'));
    document.getElementById('modal-cancel').addEventListener('click', () => updateModal.classList.add('hidden'));

    // Save update
    document.getElementById('modal-save').addEventListener('click', () => {
        axios.put(`/api/todos/${currentTodoId}`, {
            title: modalTitle.value,
            description: modalDescription.value,
            status: modalStatus.value
        }).then(() => {
            updateModal.classList.add('hidden');
            loadTodos();
        });
    });

    loadTodos();
</script>

</body>
</html>
