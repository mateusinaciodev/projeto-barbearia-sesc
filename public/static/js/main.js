// =============================
// VARIÁVEIS GLOBAIS
// =============================
let currentDate = new Date();
let events = {};

// =============================
// API - AGENDAMENTOS
// =============================
async function fetchAppointments() {

    try {

        const response = await fetch("/appointments");

        if (!response.ok) {
            throw new Error(`Erro HTTP: ${response.status}`);
        }

        const appointments = await response.json();
        console.log("appointments: ", appointments);

        events = {};

        appointments.forEach(appointment => {

            const dateKey = appointment.day_appointment;
            const eventTitle = appointment.service_description;

            if (!events[dateKey]) {
                events[dateKey] = [];
            }

            events[dateKey].push(eventTitle);

        });

    } catch (error) {

        console.error("Erro ao carregar agendamentos:", error);

    }

}

// =============================
// LOAD SELECTS
// =============================

async function loadCustomers() {

    const select = document.getElementById("selectCustomer");
    if (!select) return;

    try {

        const response = await fetch("/customers");
        const customers = await response.json();
        console.log("customers: ", customers);

        select.innerHTML = '<option value="">Selecione</option>';

        customers.forEach(customer => {

            const option = document.createElement("option");
            option.value = customer.id;
            option.textContent = customer.name;

            select.appendChild(option);

        });

    } catch (error) {

        console.error("Erro ao carregar clientes:", error);

    }

}

async function loadEmployees() {

    const select = document.getElementById("selectEmployee");
    if (!select) return;

    try {

        const response = await fetch("/employees");
        const employees = await response.json();

        console.log("employees: ", employees);

        select.innerHTML = '<option value="">Selecione</option>';

        employees.forEach(employee => {

            const option = document.createElement("option");
            option.value = employee.id;
            option.textContent = employee.name;

            select.appendChild(option);
        });

    } catch (error) {
        console.error("Erro ao carregar funcionários:", error);
    }

}

async function loadServices() {

    const select = document.getElementById("selectService");
    if (!select) return;

    try {

        const response = await fetch("/services");
        const services = await response.json();

        select.innerHTML = '<option value="">Selecione</option>';

        services.forEach(service => {

            const option = document.createElement("option");

            option.value = service.id;
            option.textContent = service.description;
            option.dataset.value = service.value_un;

            select.appendChild(option);

        });

    } catch (error) {

        console.error("Erro ao carregar serviços:", error);

    }

}

// =============================
// CALENDÁRIO
// =============================
function renderCalendar(date) {

    const agendaBody = document.getElementById("scheduleBody");
    const monthYear = document.getElementById("monthYear");

    if (!agendaBody || !monthYear) return;

    agendaBody.innerHTML = "";

    const year = date.getFullYear();
    const month = date.getMonth();

    const monthName = date.toLocaleDateString("pt-BR", { month: "long" });

    monthYear.innerText =
        monthName.charAt(0).toUpperCase() + monthName.slice(1) + " de " + year;

    const firstDay = new Date(year, month, 1).getDay();
    const daysInMonth = new Date(year, month + 1, 0).getDate();

    let week = document.createElement("div");
    week.className = "week";

    for (let i = 0; i < firstDay; i++) {

        const emptyDay = document.createElement("div");
        emptyDay.className = "day-card empty";

        week.appendChild(emptyDay);

    }

    for (let day = 1; day <= daysInMonth; day++) {

        const dayCard = document.createElement("div");
        dayCard.className = "day-card";

        const today = new Date();

        if (
            day === today.getDate() &&
            month === today.getMonth() &&
            year === today.getFullYear()
        ) {

            dayCard.style.backgroundColor = "#e8f4ff";
            dayCard.style.border = "1px solid #007bff";

        }

        const dayNumber = document.createElement("div");
        dayNumber.className = "day-number";
        dayNumber.innerText = day;

        dayCard.appendChild(dayNumber);

        const eventsContainer = document.createElement("div");
        eventsContainer.className = "events";

        const dateKey =
            `${year}-${String(month + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;

        if (events[dateKey]) {

            const eventBtn = document.createElement("div");

            eventBtn.className = "event";

            eventBtn.innerText = `Ver eventos (${events[dateKey].length})`;

            eventBtn.onclick = () => {

                alert(`Eventos do dia ${day}\n\n${events[dateKey].join("\n")}`);

            };

            eventsContainer.appendChild(eventBtn);

        }

        dayCard.appendChild(eventsContainer);
        week.appendChild(dayCard);

        if ((firstDay + day) % 7 === 0 || day === daysInMonth) {

            if (day === daysInMonth) {

                let totalCells = week.children.length;

                for (let i = totalCells; i < 7; i++) {

                    const emptyDay = document.createElement("div");
                    emptyDay.className = "day-card empty";

                    week.appendChild(emptyDay);

                }

            }

            agendaBody.appendChild(week);

            if (day !== daysInMonth) {

                week = document.createElement("div");
                week.className = "week";

            }

        }

    }

}

// =============================
// DOM READY
// =============================
document.addEventListener("DOMContentLoaded", async () => {
    // ==========================
    // NAVEGAÇÃO
    // ==========================
    document.querySelectorAll(".nav-item").forEach(item => {
        item.addEventListener("click", () => {
            const route = item.dataset.route;
            if (route) window.location.href = route;
        });
    });

    // ==========================
    // MODAL
    // ==========================
    const modal = document.getElementById("modalAppointment");
    const btnAdd = document.getElementById("btnAddAppointment");
    const closeBtn = document.getElementById("closeModal");

    if (modal && btnAdd && closeBtn) {
        btnAdd.addEventListener("click", () => {
            modal.style.display = "flex";
        });

        closeBtn.addEventListener("click", () => {
            modal.style.display = "none";
        });

        window.addEventListener("click", (e) => {
            if (e.target === modal) modal.style.display = "none";
        });
    }

    // ==========================
    // CARREGAR SELECTS
    // ==========================
    await Promise.all([
        loadCustomers(),
        loadEmployees(),
        loadServices()
    ]);

    // ==========================
    // AUTO PREENCHER VALOR SERVIÇO
    // ==========================
    const selectService = document.getElementById("selectService");
    const valueInput = document.getElementById("valueService");

    if (selectService && valueInput) {
        selectService.addEventListener("change", function () {
            const selected = this.options[this.selectedIndex];
            valueInput.value = selected.dataset.value
                ? parseFloat(selected.dataset.value).toFixed(2)
                : "";
        });

    }

    // ==========================
    // FORM AGENDAMENTO
    // ==========================
    const formAppointment = document.getElementById("formAppointment");

    if (formAppointment) {

        formAppointment.addEventListener("submit", async function (e) {

            e.preventDefault();

            const formData = new FormData(this);
            const data = Object.fromEntries(formData.entries());

            try {
                const response = await fetch("/appointments", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify(data)
                });

                if (!response.ok) throw new Error("Erro ao salvar");

                modal.style.display = "none";
                this.reset();

                location.reload();

            } catch (error) {

                console.error(error);
                alert("Erro ao salvar agendamento");

            }

        });

    }

    // ==========================
    // CALENDÁRIO
    // ==========================
    const prevBtn = document.getElementById("prev");
    const nextBtn = document.getElementById("next");

    if (prevBtn && nextBtn) {

        prevBtn.addEventListener("click", () => {

            currentDate.setMonth(currentDate.getMonth() - 1);
            renderCalendar(currentDate);

        });

        nextBtn.addEventListener("click", () => {

            currentDate.setMonth(currentDate.getMonth() + 1);
            renderCalendar(currentDate);

        });

    }

    await fetchAppointments();
    renderCalendar(currentDate);

    // ==========================
    // BOTÕES DINÂMICOS
    // ==========================
    document.addEventListener("click", async (e) => {

        const id = e.target.dataset.id;

        // if (e.target.classList.contains("btn-finish")) {

        //     if (confirm("Finalizar atendimento?")) {

        //         await fetch(`/appointments/${id}/finish`, {
        //             method: "PUT"
        //         });

        //         location.reload();

        //     }

        // }

        if (e.target.classList.contains("btn-delete")) {

            if (confirm("Deseja excluir este agendamento?")) {

                await fetch(`/appointments/${id}`, {
                    method: "DELETE"
                });

                location.reload();

            }

        }

    });
});