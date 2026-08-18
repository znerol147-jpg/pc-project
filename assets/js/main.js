/**
 * main.js - Centralized Logic for PC Project
 * Handles Authentication, Permissions, and Global UI updates.
 */

// 1. GLOBAL VARIABLES (Changed to localStorage for multi-tab support)
const savedName = localStorage.getItem("userName");
const userRole = localStorage.getItem("userRole");
const savedAvatar = localStorage.getItem("userAvatar"); 

// 2. ON PAGE LOAD
document.addEventListener("DOMContentLoaded", function() {
    
    // A. Apply Role-Based Permissions
    applyPermissions();

    // B. Restore User Name in Header
    const headerNameEl = document.getElementById("headerUserName");
    if (headerNameEl && savedName) {
        headerNameEl.innerText = savedName;
    }

    // C. Restore User Avatar
    loadUserAvatar();

    // D. Restore Dark Mode (Changed to localStorage)
    if (localStorage.getItem("darkMode") === "true") {
        document.body.classList.add("dark-mode");
        const toggle = document.getElementById("darkModeToggle");
        if(toggle) toggle.checked = true;
    }
});

// 3. COMMON FUNCTIONS

function loadUserAvatar() {
    // Changed to localStorage
    const avatarPath = localStorage.getItem("userAvatar");
    const headerImg = document.getElementById('headerAvatar');
    const headerIcon = document.getElementById('headerIcon');

    // Only run if we have an image element in the HTML
    if (headerImg && avatarPath) {
        // Assume we are in 'pages/', so go up one level
        headerImg.src = "../assets/uploads/" + avatarPath;
        headerImg.style.display = "block"; // Show the image
        
        if(headerIcon) headerIcon.style.display = "none"; // Hide the default icon
    }
}

async function logout() {
    try {
        await fetch('../logout.php', { 
            method: 'POST',
            credentials: 'include' 
        });
    } catch (error) {
        console.error("Logout Log Failed", error);
    }
    // Clear all cross-tab data
    localStorage.clear();
    sessionStorage.clear(); // Just in case any old data is lingering
    window.location.href = "../signin.php"; // Pointing to your new signin page!
}

function escapeHtml(text) {
    if (text === null || text === undefined) return "";
    return String(text)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

function applyPermissions() {
    // 1. Sidebar Links
    const links = document.querySelectorAll('.nav-item');
    links.forEach(link => {
        const text = link.innerText.trim();
        
        if (userRole !== 'admin' && text.includes('Audit Logs')) {
            link.style.display = 'none';
        }
        if (userRole === 'sales_manager') {
            if (text.includes('Suppliers') || text.includes('Orders')) {
                link.style.display = 'none';
            }
        }
    });

    // 2. Action Buttons (Delete is Admin only)
    if (userRole !== 'admin') {
        document.querySelectorAll('.delete-btn').forEach(btn => btn.style.display = 'none');
    }

    // 3. Sales Manager Restrictions
    if (userRole === 'sales_manager') {
        const path = window.location.href; 

        // Block Add/Edit on Inventory & Settings
        if (path.includes('inventory.php') || path.includes('settings.php')) {
            const addBtn = document.querySelector('.btn-add');
            if (addBtn) addBtn.style.display = 'none';
            document.querySelectorAll('.edit-btn').forEach(btn => btn.style.display = 'none');
            document.querySelectorAll('.archive-btn').forEach(btn => btn.style.display = 'none');
            const archiveToggle = document.getElementById('archiveToggleBtn');
            if (archiveToggle) archiveToggle.style.display = 'none';
        } 
        // Allow Add/Edit on Clients & Builds
        else if (path.includes('clients.php') || path.includes('custom_builds.php')) {
            const addBtn = document.querySelector('.btn-add');
            if (addBtn) addBtn.style.display = 'flex';
            document.querySelectorAll('.edit-btn').forEach(btn => btn.style.display = 'flex');
            document.querySelectorAll('.archive-btn').forEach(btn => btn.style.display = 'none');
        }
    }

    // 4. Settings Page Tabs
    if (document.getElementById('teamTab') && userRole !== 'admin') {
        document.getElementById("teamTab").style.display = 'none';
        document.getElementById("companyTab").style.display = 'none';
        document.getElementById("dataTab").style.display = 'none';
    }
}

// ==========================================
// 🚨 CROSS-TAB AUTO LOGOUT SYNC 🚨
// ==========================================
// This listens for changes to localStorage from OTHER tabs.
window.addEventListener('storage', function(event) {
    // If the userRole was removed (because they clicked logout on another tab)
    if (!localStorage.getItem('userRole')) {
        // Instantly redirect this tab to the login screen
        window.location.href = '../signin.php';
    }
});

// ==========================================
// TOAST NOTIFICATION SYSTEM
// ==========================================

// Ensure the container exists on the page
function ensureToastContainer() {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        document.body.appendChild(container);
    }
    return container;
}

// The master function to show a notification
function showNotification(message, type = 'success', duration = 4000) {
    const container = ensureToastContainer();
    
    // Create the toast element
    const toast = document.createElement('div');
    toast.className = `modern-toast toast-${type}`;
    
    // Pick the right icon based on the type
    let iconClass = 'fa-circle-check'; // Default success
    if (type === 'error') iconClass = 'fa-circle-exclamation';
    if (type === 'warning') iconClass = 'fa-triangle-exclamation';

    toast.innerHTML = `<i class="fa-solid ${iconClass}"></i> <span>${message}</span>`;
    
    // Add to screen
    container.appendChild(toast);
    
    // Trigger animation slightly after adding to DOM
    setTimeout(() => toast.classList.add('show'), 10);
    
    // Remove after duration
    setTimeout(() => {
        toast.classList.remove('show');
        setTimeout(() => toast.remove(), 400); // Wait for slide-out animation to finish
    }, duration);
}

// Helper shortcuts for you to use in your code!
function notifySuccess(msg) { showNotification(msg, 'success'); }
function notifyError(msg)   { showNotification(msg, 'error', 6000); } // Errors stay longer
function notifyWarning(msg) { showNotification(msg, 'warning'); }