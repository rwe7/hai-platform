# Set up the Google Forms feedback form (Apps Script)

No prior Google Apps Script experience needed.
About **10 minutes** the first time (mostly authorization).

The form is created by a script in this repository so it can be
recreated and versioned like the rest of the project.

**Script file:** [tools/google-forms/create-feedback-form.gs](../../tools/google-forms/create-feedback-form.gs)

Question wording (copy/paste reference): [google-forms-feedback.md](google-forms-feedback.md)

---

## 1. Open Google Apps Script

1. In your browser, go to [https://script.google.com](https://script.google.com)  
2. Sign in with the Google account that should **own** the form  
   (the account that will see responses).  
3. Click **New project**.  
4. Optional: rename the project (top left) to  
   `Community Platform — Feedback Form`.

---

## 2. Paste the script

1. Delete any sample code in the editor (`function myFunction() { ... }`).  
2. Open `tools/google-forms/create-feedback-form.gs` from this repository.  
3. Copy the **entire** file.  
4. Paste it into the Apps Script editor.  
5. Click the disk icon (or Ctrl+S / Cmd+S) to save.

---

## 3. Run the script

1. At the top, ensure the function dropdown shows **`createFeedbackForm`**.  
2. Click **Run**.  
3. The first time, Google asks for authorization — continue with step 4.

---

## 4. Authorize the script

1. Click **Review permissions**.  
2. Choose your Google account.  
3. You may see “Google hasn’t verified this app” — that is normal for a  
   personal script. Click **Advanced** → **Go to … (unsafe)**.  
4. Review the permissions (it needs access to create/manage Forms).  
5. Click **Allow**.  
6. Click **Run** again if the first run stopped at authorization.

---

## 5. Find the generated form

After a successful run:

1. Open **View → Logs** (or **Executions**) in Apps Script.  
2. You should see two URLs:
   - **Edit URL** — for you (edit questions, see responses)  
   - **Public URL** — for reviewers (share this one)  
3. You can also open [Google Drive](https://drive.google.com) — the new  
   form appears as a Forms file named  
   **Community Platform Experience Prototype Feedback**.

---

## 6. Get the public sharing URL

Use the **Public URL** from the logs (`form.getPublishedUrl()`),  
or in the Form editor:

1. Open the form via the Edit URL.  
2. Click **Send**.  
3. Copy the link icon URL (looks like  
   `https://docs.google.com/forms/d/e/.../viewform`).

That is the URL reviewers should open.

Optional: under **Settings**, confirm that “Collect email addresses” is
off (the script already does this; email is asked only if someone opts in).

---

## 7. Put the URL into the prototype

Replace every `GOOGLE_FORMS_URL_PLACEHOLDER` with the public URL in:

| File | What to change |
|------|----------------|
| `docs/user-validation/prototype-information.md` | Feedback Form link |
| `modules/prototype/views/home/about.php` | Feedback Form block |

Then regenerate and publish:

```bash
npx md-to-pdf docs/user-validation/prototype-information.md
node tools/static-export/export-prototype.cjs
git add docs/user-validation modules/prototype/views/home/about.php static
git commit -m "Add Google Forms feedback URL for user validation"
git push origin master
```

After Pages deploys, check:

- https://rwe7.github.io/hai-platform/about.html  
- PDF download from that page  

---

## Recreating or updating the form

- To recreate from scratch: run `createFeedbackForm` again (creates a **new** form).  
- To tweak wording: edit the existing form in Google Forms, or update the  
  `.gs` file and create a new form, then update the placeholder URL.  
- Keep the script in git so the form definition stays versioned.

---

## Contact (questions only — not for feedback)

Phone for questions / technical problems: **+49 177 4881 481** (Ralph Werchner)  
Prototype feedback must go through the Google Form.
