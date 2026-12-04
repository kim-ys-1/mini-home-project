// 공통 스크립트: 모바일 메뉴, 토스트 자동 닫힘, 삭제 확인, 글자 수 표시
(function () {
  'use strict';

  // 모바일 메뉴 열기/닫기
  var toggle = document.querySelector('[data-nav-toggle]');
  var panel = document.getElementById('nav-collapse');
  if (toggle && panel) {
    toggle.addEventListener('click', function () {
      var open = panel.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  // 토스트: 4초 뒤 사라짐
  document.querySelectorAll('.toast').forEach(function (el) {
    setTimeout(function () {
      el.classList.add('hide');
      setTimeout(function () { el.remove(); }, 350);
    }, 4000);
  });

  // 삭제·권한 변경 등 위험 동작은 확인 후 제출
  document.querySelectorAll('form[data-confirm]').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      if (!window.confirm(form.getAttribute('data-confirm'))) {
        e.preventDefault();
      }
    });
  });

  // 글자 수 표시: <textarea data-counter="#id" maxlength="..">
  document.querySelectorAll('[data-counter]').forEach(function (field) {
    var out = document.querySelector(field.getAttribute('data-counter'));
    if (!out) { return; }
    var max = field.getAttribute('maxlength');
    var update = function () {
      out.textContent = field.value.length + (max ? ' / ' + max : '') + '자';
    };
    field.addEventListener('input', update);
    update();
  });
})();
