/**
 * Community Platform — Experience Prototype feedback form
 *
 * Creates a complete Google Form in the Google account of whoever runs
 * this script. No manual form building required.
 *
 * How to run: see docs/user-validation/google-forms-setup.md
 *
 * After creation, copy the public URL into:
 *   - docs/user-validation/prototype-information.md
 *   - modules/prototype/views/home/about.php
 * then regenerate the PDF and static site.
 */

/**
 * Entry point — run this function from the Apps Script editor.
 */
function createFeedbackForm() {
  var TITLE = 'Community Platform Experience Prototype Feedback';

  var DESCRIPTION =
    'Thank you for taking the time to explore the Community Platform ' +
    'Experience Prototype.\n\n' +
    'Your feedback will directly influence the future development of the ' +
    'platform.\n\n' +
    'There are no right or wrong answers.\n\n' +
    'Honest criticism is much more valuable than polite praise.\n\n' +
    'Prototype: https://rwe7.github.io/hai-platform/\n' +
    'About: https://rwe7.github.io/hai-platform/about.html';

  var CONFIRMATION =
    'Thank you very much for your feedback.\n\n' +
    'Your observations will directly influence the future development of ' +
    'the Community Platform.';

  // --- Create form --------------------------------------------------------
  var form = FormApp.create(TITLE);
  form.setDescription(DESCRIPTION);
  form.setConfirmationMessage(CONFIRMATION);
  form.setProgressBar(true);
  form.setCollectEmail(false);
  form.setAllowResponseEdits(false);
  form.setLimitOneResponsePerUser(false);
  form.setShuffleQuestions(false);

  // --- Section: perspective -----------------------------------------------
  form.addPageBreakItem().setTitle('Your perspective');

  form
    .addMultipleChoiceItem()
    .setTitle('Which perspective best describes you?')
    .setChoiceValues([
      'Interested visitor',
      'First-time participant',
      'Returning participant',
      'Organizer',
      'Facilitator',
      'Administrator',
    ])
    .showOtherOption(true)
    .setRequired(true);

  // --- Section: overall impression ----------------------------------------
  form.addPageBreakItem().setTitle('Overall impression');

  form
    .addMultipleChoiceItem()
    .setTitle(
      'Imagine this platform already existed and was available for your next ' +
        'HAI workshop.\n\nWould you choose to use it?',
    )
    .setChoiceValues([
      'Definitely',
      'Probably',
      'Not sure',
      'Probably not',
      'Definitely not',
    ])
    .setRequired(true);

  form
    .addParagraphTextItem()
    .setTitle('Why?')
    .setHelpText('What makes you say that? Why or why not?')
    .setRequired(true);

  // --- Section: experience ------------------------------------------------
  form.addPageBreakItem().setTitle('Your experience');

  form
    .addParagraphTextItem()
    .setTitle('What particularly impressed you?')
    .setRequired(false);

  form
    .addParagraphTextItem()
    .setTitle('What confused you?')
    .setRequired(false);

  // --- Section: priorities & follow-up ------------------------------------
  form.addPageBreakItem().setTitle('Priorities');

  form
    .addParagraphTextItem()
    .setTitle('If you could improve only ONE thing, what would it be?')
    .setRequired(true);

  form
    .addMultipleChoiceItem()
    .setTitle(
      'May we contact you if we have a follow-up question about your feedback?',
    )
    .setChoiceValues(['Yes', 'No'])
    .setRequired(false);

  form
    .addTextItem()
    .setTitle('If yes, please leave your email address.')
    .setHelpText('Only needed if you answered Yes above.')
    .setRequired(false);

  // --- URLs ---------------------------------------------------------------
  var editUrl = form.getEditUrl();
  var publishedUrl = form.getPublishedUrl();

  Logger.log('========================================');
  Logger.log('Form created successfully.');
  Logger.log('Edit URL (owner):     ' + editUrl);
  Logger.log('Public URL (share):   ' + publishedUrl);
  Logger.log('========================================');
  Logger.log(
    'Next: replace GOOGLE_FORMS_URL_PLACEHOLDER with the Public URL ' +
      'in the prototype docs, regenerate the PDF, re-export static, push.',
  );

  // Also return for programmatic callers / library use
  return {
    title: TITLE,
    editUrl: editUrl,
    publishedUrl: publishedUrl,
    formId: form.getId(),
  };
}
