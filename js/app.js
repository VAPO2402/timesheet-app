// js/app.js
async function apiFetch(url, method = 'GET', body = null) {
    const options = { method };
    if (body) {
        options.headers = { 'Content-Type': 'application/json' };
        options.body = JSON.stringify(body);
    }
    const res = await fetch(url, options);
    if (!res.ok) {
        const err = await res.json();
        throw new Error(err.message || 'API error');
    }
    return res.json();
}

function validateHours(hours) {
    if (hours <= 0 || hours % 0.5 !== 0) {
        throw new Error('Hours must be >0 in 0.5 increments');
    }
}

async function loadProjects(selectId) {
    try {
        const projects = await apiFetch('../api/projects.php');
        const select = document.getElementById(selectId);
        select.innerHTML = '<option value="">Select Project</option>';
        projects.forEach(p => {
            select.innerHTML += `<option value="${p.id}">${p.name}</option>`;
        });
    } catch (e) {
        showError(e.message);
    }
}

async function loadActivities(projectId, selectId) {
    if (!projectId) return;
    try {
        const activities = await apiFetch(`../api/activities.php?project_id=${projectId}`);
        const select = document.getElementById(selectId);
        select.innerHTML = '<option value="">Select Activity</option>';
        activities.forEach(a => {
            select.innerHTML += `<option value="${a.id}">${a.name} (${a.is_billable ? 'Billable' : 'Non-Billable'})</option>`;
        });
    } catch (e) {
        showError(e.message);
    }
}

function showError(msg, elemId = 'error') {
    document.getElementById(elemId).textContent = msg;
}

async function logout() {
    await apiFetch('../api/auth.php?action=logout', 'GET');
    window.location.href = 'views/login.php';
}