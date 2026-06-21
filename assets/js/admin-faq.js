(() => {
  'use strict';

  const topicList = document.querySelector('[data-faq-topic-list]');
  if (!topicList) return;

  const topicTemplate = document.querySelector('[data-topic-template]');
  const questionTemplate = document.querySelector('[data-question-template]');

  const reindexQuestions = (topicRow, topicIndex) => {
    topicRow.querySelectorAll('[data-faq-question-row]').forEach((questionRow, questionIndex) => {
      questionRow.querySelectorAll('[name]').forEach((field) => {
        field.name = field.name
          .replace(/faq_topics\[[^\]]+\]/, `faq_topics[${topicIndex}]`)
          .replace(/\[questions\]\[[^\]]+\]/, `[questions][${questionIndex}]`);
      });
    });
  };

  const reindexAll = () => {
    topicList.querySelectorAll('[data-faq-topic-row]').forEach((topicRow, topicIndex) => {
      topicRow.querySelectorAll('[data-faq-topic-field]').forEach((field) => {
        field.name = field.name.replace(/faq_topics\[[^\]]+\]/, `faq_topics[${topicIndex}]`);
      });
      reindexQuestions(topicRow, topicIndex);
    });
  };

  const createFromTemplate = (html) => {
    const wrapper = document.createElement('div');
    wrapper.innerHTML = html.trim();
    return wrapper.firstElementChild;
  };

  const addTopic = () => {
    if (!topicTemplate) return;
    const topicIndex = topicList.querySelectorAll('[data-faq-topic-row]').length;
    const row = createFromTemplate(topicTemplate.innerHTML.replaceAll('__TOPIC_INDEX__', String(topicIndex)));
    if (!row) return;
    topicList.appendChild(row);
    row.querySelector('input[type="text"]')?.focus();
    reindexAll();
  };

  const addQuestion = (topicRow) => {
    if (!questionTemplate) return;
    const topicIndex = [...topicList.querySelectorAll('[data-faq-topic-row]')].indexOf(topicRow);
    const questionIndex = topicRow.querySelectorAll('[data-faq-question-row]').length;
    const html = questionTemplate.innerHTML
      .replaceAll('__TOPIC_INDEX__', String(topicIndex))
      .replaceAll('__QUESTION_INDEX__', String(questionIndex));
    const row = createFromTemplate(html);
    if (!row) return;
    topicRow.querySelector('[data-faq-question-list]')?.appendChild(row);
    row.querySelector('input[type="text"]')?.focus();
    reindexAll();
  };

  const moveRow = (row, direction) => {
    if (!row) return;
    if (direction === 'up') {
      const prev = row.previousElementSibling;
      if (prev) row.parentNode.insertBefore(row, prev);
    } else {
      const next = row.nextElementSibling;
      if (next) row.parentNode.insertBefore(next, row);
    }
    reindexAll();
  };

  let dragged = null;

  const bindDragList = (list, rowSelector) => {
    list.addEventListener('dragstart', (event) => {
      if (rowSelector === '[data-faq-topic-row]' && event.target.closest('[data-faq-question-row]')) return;
      dragged = event.target.closest(rowSelector);
      if (!dragged) return;
      dragged.classList.add('is-dragging');
      event.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragover', (event) => {
      if (rowSelector === '[data-faq-topic-row]' && event.target.closest('[data-faq-question-row]')) return;
      event.preventDefault();
      const target = event.target.closest(rowSelector);
      if (!dragged || !target || target === dragged || target.parentNode !== dragged.parentNode) return;
      const rect = target.getBoundingClientRect();
      target.parentNode.insertBefore(dragged, event.clientY < rect.top + rect.height / 2 ? target : target.nextSibling);
    });

    list.addEventListener('dragend', () => {
      dragged?.classList.remove('is-dragging');
      if (dragged) dragged.draggable = false;
      dragged = null;
      reindexAll();
    });

    list.addEventListener('pointerdown', (event) => {
      if (rowSelector === '[data-faq-topic-row]' && event.target.closest('[data-faq-question-row]')) return;
      const handle = event.target.closest('[data-drag-handle]');
      const row = handle?.closest(rowSelector);
      if (row) row.draggable = true;
    });

    list.addEventListener('pointerup', (event) => {
      const row = event.target.closest(rowSelector);
      if (row && !row.classList.contains('is-dragging')) row.draggable = false;
    });
  };

  document.querySelector('[data-add-topic]')?.addEventListener('click', addTopic);

  topicList.addEventListener('click', (event) => {
    const addQuestionButton = event.target.closest('[data-add-question]');
    if (addQuestionButton) {
      addQuestion(addQuestionButton.closest('[data-faq-topic-row]'));
      return;
    }

    const removeTopicButton = event.target.closest('[data-remove-topic]');
    if (removeTopicButton) {
      removeTopicButton.closest('[data-faq-topic-row]')?.remove();
      reindexAll();
      return;
    }

    const removeQuestionButton = event.target.closest('[data-remove-row]');
    if (removeQuestionButton) {
      removeQuestionButton.closest('[data-faq-question-row]')?.remove();
      reindexAll();
      return;
    }

    const moveButton = event.target.closest('.service-move-btn');
    if (moveButton) {
      const topicRow = moveButton.closest('[data-faq-topic-row]');
      const questionRow = moveButton.closest('[data-faq-question-row]');
      moveRow(questionRow || topicRow, moveButton.classList.contains('up') ? 'up' : 'down');
    }
  });

  bindDragList(topicList, '[data-faq-topic-row]');
  topicList.querySelectorAll('[data-faq-question-list]').forEach((list) => {
    bindDragList(list, '[data-faq-question-row]');
    list.dataset.dragBound = 'true';
  });

  topicList.addEventListener('click', (event) => {
    if (event.target.closest('[data-add-question]')) {
      topicList.querySelectorAll('[data-faq-question-list]').forEach((list) => {
        if (!list.dataset.dragBound) {
          bindDragList(list, '[data-faq-question-row]');
          list.dataset.dragBound = 'true';
        }
      });
    }
  });

  reindexAll();
})();
