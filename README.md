# Challenge Guide: The "No-Refresh" Feel

This is your roadmap. No code, just concepts. Can you build it?

## 1. The Edit Problem
**The Goal:** Change a user's name without leaving the page.
**The Solution:**
1.  **The Hidden Stage**: Build a form in HTML that sits on top of everything (CSS `position: fixed`). Hide it by default.
2.  **The Trigger**: When clicking "Edit", use JavaScript to specific values (Name/Email) from the row and put them into that hidden form. Then show it.
3.  **The Save**: When the form submits, PHP catches the data, updates the database, and reloads the page.

## 2. The Delete Problem
**The Goal:** Prevent accidental deletions.
**The Solution:**
1.  **The Warning**: Create another hidden modal that just says "Are you sure?" in big red text.
2.  **The Trigger**: "Delete" button opens this modal and stores the ID to be deleted.
3.  **The Action**: "Yes" button submits the form to PHP, which runs the `DELETE` SQL command.

## 3. The "Jump" Problem
**The Goal:** Keep the user in the same spot after the page reloads.
**The Trick:**
*   Browsers forget your scroll position on refresh.
*   **Fix**: Use JavaScript to save your scroll position (`window.scrollY`) into the browser's temporary memory (`sessionStorage`) right before the page unloads.
*   On the next load, check that memory and scroll back instantly.

---
## Novice Pointers & Best Practices 🎓

### For Phase 1: HTML & CSS
*   **Don't Fight the Flow**: Use a separate container for your modal (outside your main sections). It prevents weird layout bugs.
*   **Button Types Matter**: Inside a `<form>`, a `<button>` tries to submit by default. If you want a "Cancel" button, always strictly define it as `<button type="button">`.
*   **CSS Variables**: You already have colors like `var(--accent)`. Use them! It keeps your design consistent.

### For Phase 2: JavaScript
*   **Console is King**: If something doesn't work, add `console.log('I am here')` inside your function. It's the only way to know if your code actually ran.
*   **Check Your Types**: When you pass an ID like `123` vs a name like `'John'`, string quotes matter. If your JS breaks on names with spaces, check your quotes!
*   **Clean Up**: If you add an event listener (like `mousedown`), make sure you don't add it 100 times. Adding it once outside your functions is usually best.

### For Phase 3: PHP
*   **Never Trust the User**: Even if your HTML says `type="email"`, a hacker can send garbage. Always validate on the server side (`filter_var`).
*   **The "Double Post" Problem**: If you just `echo "Saved!"`, hitting Refresh will submit the form again (and might duplicate data). Always use `header("Location: ...")` to redirect to a clean page.
*   **Stop Execution**: After a `header` redirect, always write `exit();`. Otherwise, your PHP keeps running invisibly in the background!

### For Phase 4: Persistence
*   **Session vs Local**: We used `sessionStorage` (clears when tab closes) instead of `localStorage` (stays forever). For UI state like scrolling, "Session" is usually cleaner.

---
*"The best way to learn is to build it yourself."*