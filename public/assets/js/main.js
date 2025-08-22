class TaskManager {
  constructor() {
    this.baseURL = window.location.origin;
    this.init();
  }

  init() {
    this.bindEvents();
    this.loadTasks();
  }

  bindEvents() {
    // Add task form
    document.getElementById("add-task-form").addEventListener("submit", (e) => {
      e.preventDefault();
      this.addTask();
    });
  }

  async makeRequest(url, options = {}) {
    try {
      const response = await fetch(url, {
        headers: {
          "Content-Type": "application/json",
          "X-Requested-With": "XMLHttpRequest",
          ...options.headers,
        },
        ...options,
      });

      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }

      return await response.json();
    } catch (error) {
      console.error("Request failed:", error);
      this.showMessage(
        "Error de conexión. Por favor, intenta nuevamente.",
        "error"
      );
      throw error;
    }
  }

  async loadTasks() {
    this.showLoading(true);
    try {
      const result = await this.makeRequest(`${this.baseURL}/tasks`);
      this.renderTasks(result.data || []);
      this.updateStats(result.data || []);
    } catch (error) {
      console.error("Failed to load tasks:", error);
    } finally {
      this.showLoading(false);
    }
  }

  async addTask() {
    const titleInput = document.getElementById("new-task-title");
    const title = titleInput.value.trim();

    if (!title) {
      this.showMessage("Por favor, ingresa un título para la tarea.", "error");
      return;
    }

    try {
      const result = await this.makeRequest(`${this.baseURL}/tasks`, {
        method: "POST",
        body: JSON.stringify({
          title,
          completed: false,
        }),
      });

      if (result.status === "success") {
        titleInput.value = "";
        this.showMessage("Tarea agregada exitosamente!", "success");
        this.loadTasks(); // Reload tasks
      }
    } catch (error) {
      console.error("Failed to add task:", error);
    }
  }

  async updateTask(id, data) {
    try {
      const result = await this.makeRequest(`${this.baseURL}/tasks/${id}`, {
        method: "PUT",
        body: JSON.stringify(data),
      });

      if (result.status === "success") {
        this.showMessage("Tarea actualizada exitosamente!", "success");
        this.loadTasks(); // Reload tasks
      }
    } catch (error) {
      console.error("Failed to update task:", error);
    }
  }

  async deleteTask(id) {
    if (!confirm("¿Estás seguro de que quieres eliminar esta tarea?")) {
      return;
    }

    try {
      const result = await this.makeRequest(`${this.baseURL}/tasks/${id}`, {
        method: "DELETE",
      });

      if (result.status === "success") {
        this.showMessage("Tarea eliminada exitosamente!", "success");
        this.loadTasks(); // Reload tasks
      }
    } catch (error) {
      console.error("Failed to delete task:", error);
    }
  }

  async toggleTask(id) {
    try {
      const result = await this.makeRequest(
        `${this.baseURL}/tasks/${id}/toggle`,
        {
          method: "PUT",
        }
      );

      if (result.status === "success") {
        this.loadTasks(); // Reload tasks
      }
    } catch (error) {
      console.error("Failed to toggle task:", error);
    }
  }

  renderTasks(tasks) {
    const tasksList = document.getElementById("tasks-list");
    const emptyState = document.getElementById("empty-state");

    if (!tasks || tasks.length === 0) {
      tasksList.innerHTML = "";
      emptyState.style.display = "block";
      return;
    }

    emptyState.style.display = "none";

    tasksList.innerHTML = tasks
      .map(
        (task) => `
                    <li class="task-item fade-in ${
                      task.completed ? "completed" : ""
                    }" data-task-id="${task.id}">
                        <input type="checkbox" 
                               class="task-checkbox" 
                               ${task.completed ? "checked" : ""}
                               onchange="taskManager.toggleTask(${task.id})">
                        <span class="task-title ${
                          task.completed ? "completed" : ""
                        }" 
                              onclick="taskManager.editTask(${task.id})"
                              id="task-title-${task.id}">
                            ${this.escapeHtml(task.title)}
                        </span>
                        <div class="task-meta">
                            ${this.formatDate(task.created_at)}
                        </div>
                        <div class="task-actions">
                            <button class="btn btn-warning" onclick="taskManager.editTask(${
                              task.id
                            })">
                                Editar
                            </button>
                            <button class="btn btn-danger" onclick="taskManager.deleteTask(${
                              task.id
                            })">
                                Eliminar
                            </button>
                        </div>
                    </li>
                `
      )
      .join("");
  }

  editTask(id) {
    const taskTitleElement = document.getElementById(`task-title-${id}`);
    const currentTitle = taskTitleElement.textContent.trim();

    // Create input field
    const input = document.createElement("input");
    input.type = "text";
    input.className = "task-title-input";
    input.value = currentTitle;

    // Replace span with input
    taskTitleElement.style.display = "none";
    taskTitleElement.parentNode.insertBefore(
      input,
      taskTitleElement.nextSibling
    );

    // Focus and select text
    input.focus();
    input.select();

    // Handle save on enter or blur
    const saveEdit = () => {
      const newTitle = input.value.trim();
      if (newTitle && newTitle !== currentTitle) {
        this.updateTask(id, {
          title: newTitle,
        });
      } else {
        // Restore original title
        taskTitleElement.style.display = "inline";
        input.remove();
      }
    };

    input.addEventListener("blur", saveEdit);
    input.addEventListener("keypress", (e) => {
      if (e.key === "Enter") {
        saveEdit();
      } else if (e.key === "Escape") {
        taskTitleElement.style.display = "inline";
        input.remove();
      }
    });
  }

  updateStats(tasks) {
    const total = tasks.length;
    const completed = tasks.filter((task) => task.completed).length;
    const pending = total - completed;

    document.getElementById("total-tasks").textContent = total;
    document.getElementById("completed-tasks").textContent = completed;
    document.getElementById("pending-tasks").textContent = pending;
  }

  showMessage(message, type = "success") {
    const messagesDiv = document.getElementById("messages");
    const messageEl = document.createElement("div");
    messageEl.className = type;
    messageEl.textContent = message;

    messagesDiv.appendChild(messageEl);

    // Auto remove after 5 seconds
    setTimeout(() => {
      messageEl.remove();
    }, 5000);
  }

  showLoading(show) {
    document.getElementById("loading").style.display = show ? "block" : "none";
  }

  escapeHtml(text) {
    const div = document.createElement("div");
    div.textContent = text;
    return div.innerHTML;
  }

  formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString("es-ES", {
      year: "numeric",
      month: "short",
      day: "numeric",
      hour: "2-digit",
      minute: "2-digit",
    });
  }
}

// Initialize the task manager when DOM is loaded
document.addEventListener("DOMContentLoaded", () => {
  window.taskManager = new TaskManager();
});
