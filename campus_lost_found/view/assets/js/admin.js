// 1. AJAX: change status without reloading the page
document.querySelectorAll('.toggle').forEach(function (button) {
	button.addEventListener('click', function () {
		if (!confirm('Change the status of this record?')) { return; }
		var data = new FormData();
		data.append('type', button.dataset.type);
		data.append('id', button.dataset.id);
		data.append('token', document.body.dataset.token);

		fetch('../api/toggleStatus.php', { method: 'POST', body: data })
			.then(function (response) { return response.json(); })
			.then(function (result) {
				if (!result.success) { alert(result.message); return; }
				var badge = button.closest('tr').querySelector('.badge');
				badge.textContent = result.status;
				badge.className = 'badge ' + (result.status === 'Active' ? 'badge-active' : 'badge-deactivated');
			})
			.catch(function () { alert('Request failed. Please reload the page.'); });
	});
});

// 2. AJAX: warn about a used email while creating / editing a user
var userForm = document.getElementById('user-form');
if (userForm) {
	var email = userForm.elements['email'];
	email.addEventListener('blur', function () {
		var url = '../api/checkEmail.php?email=' + encodeURIComponent(email.value.trim()) + '&id=' + userForm.elements['id'].value;
		fetch(url)
			.then(function (response) { return response.json(); })
			.then(function (result) {
				email.parentNode.querySelector('.field-error').textContent = result.taken ? 'This email already exists' : '';
			});
	});
}

// 3. Confirm before deleting
document.querySelectorAll('form[data-confirm]').forEach(function (form) {
	form.addEventListener('submit', function (event) {
		if (!confirm(form.dataset.confirm)) { event.preventDefault(); }
	});
});

// 4. Context menu: right-click a table row to see the same actions as its buttons
var menu = document.createElement('div');
menu.className = 'context-menu';
menu.hidden = true;
document.body.appendChild(menu);

document.querySelectorAll('tr.has-menu').forEach(function (row) {
	row.addEventListener('contextmenu', function (event) {
		if (event.target.tagName === 'INPUT') { return; } // keep copy/paste menu in text boxes
		event.preventDefault();
		menu.innerHTML = '';
		row.querySelectorAll('.btn-action').forEach(function (action) {
			var item = document.createElement('button');
			item.type = 'button';
			item.textContent = action.textContent;
			item.addEventListener('click', function () { action.click(); });
			menu.appendChild(item);
		});
		menu.hidden = false;
		// keep the menu inside the window
		menu.style.left = Math.min(event.clientX, window.innerWidth - menu.offsetWidth - 8) + 'px';
		menu.style.top = Math.min(event.clientY, window.innerHeight - menu.offsetHeight - 8) + 'px';
	});
});

function hideMenu() { menu.hidden = true; }
document.addEventListener('click', hideMenu);
window.addEventListener('scroll', hideMenu);
document.addEventListener('keydown', function (event) {
	if (event.key === 'Escape') { hideMenu(); }
});
