(function ($) {
  'use strict';

  var root = $('#ai-chat');
  if (!root.length) return;

  var endpoint = String(root.data('endpoint')).replace(/\/$/, '');
  var apiKey = String(root.data('api-key') || '');
  var model = String(root.data('model') || '');
  var panel = root.find('.ai-chat-panel');
  var launcher = root.find('.ai-chat-launcher');
  var messages = root.find('.ai-chat-messages');
  var input = root.find('.ai-chat-input');
  var send = root.find('.ai-chat-send');
  var history = [];

  var medicalPatterns = [
    /\b(medis|medical|dokter|pasien|rumah sakit|rs|klinik|obat|gejala|diagnos|penyakit|terapi|perawatan|kesehatan|keperawatan|farmasi|laboratorium|radiologi|triase|igd|ugd|rekam medis|medical record|hasil pemeriksaan|dosis|efek samping|vaksin|gizi|diet|luka|demam|nyeri|batuk|sesak|tekanan darah|gula darah|icd(?:[ -]?(?:9|10))?|kode diagnosis)\b/i,
    /\b(health|doctor|patient|hospital|clinic|medicine|symptom|disease|treatment|healthcare|icd|code)\b/i
  ];

  function addMessage(text, own) {
    var name = own ? 'Anda' : 'Asisten Medis';
    var cls = own ? ' right' : '';
    var side = own ? 'float-right' : 'float-left';
    messages.append('<div class="direct-chat-msg' + cls + '"><div class="direct-chat-infos clearfix"><span class="direct-chat-name ' + side + '">' + name + '</span></div><div class="direct-chat-text">' + $('<div>').text(text).html() + '</div></div>');
    messages.scrollTop(messages[0].scrollHeight);
  }

  function ask(question) {
    if (!apiKey || !model || endpoint.indexOf('IP-SERVER') !== -1) {
      addMessage('Konfigurasi AI belum lengkap. Administrator perlu mengisi aiChat.endpoint, aiChat.apiKey, dan aiChat.model pada file .env server.', false);
      return;
    }

    addMessage(question, true);
    history.push({ role: 'user', content: question });
    input.val('').prop('disabled', true);
    send.prop('disabled', true);

    $.ajax({
      url: endpoint + '/chat/completions',
      method: 'POST',
      headers: { Authorization: 'Bearer ' + apiKey },
      contentType: 'application/json',
      dataType: 'json',
      data: JSON.stringify({
        model: model,
        temperature: 0.2,
        messages: [{ role: 'system', content: 'Anda adalah asisten informasi medis untuk staf rumah sakit. Jawab hanya pertanyaan yang berkaitan dengan medis, kesehatan, atau operasional layanan rumah sakit. Jika topik tidak relevan, tolak dengan sopan. Jangan mendiagnosis, meresepkan obat, atau meminta identitas pasien. Sarankan konsultasi tenaga kesehatan untuk keputusan klinis dan layanan gawat darurat untuk keadaan darurat. Jawab dalam Bahasa Indonesia.' }].concat(history)
      })
    }).done(function (response) {
      var answer = response.choices && response.choices[0] && response.choices[0].message && response.choices[0].message.content;
      answer = answer || 'AI tidak mengembalikan jawaban.';
      history.push({ role: 'assistant', content: answer });
      addMessage(answer, false);
    }).fail(function (xhr) {
      history.pop();
      var error = xhr.responseJSON && xhr.responseJSON.error && xhr.responseJSON.error.message;
      addMessage('Gagal menghubungi 9Router' + (error ? ': ' + error : '.'), false);
    }).always(function () {
      input.prop('disabled', false).focus();
      send.prop('disabled', false);
    });
  }

  launcher.on('click', function () {
    var isHidden = panel.prop('hidden');
    panel.prop('hidden', !isHidden);
    launcher.attr('aria-expanded', String(isHidden));
    if (isHidden) input.focus();
  });

  root.find('.ai-chat-close').on('click', function () {
    panel.prop('hidden', true);
    launcher.attr('aria-expanded', 'false');
  });

  root.find('.ai-chat-form').on('submit', function (event) {
    event.preventDefault();
    var question = input.val().trim();
    if (!question) return;
    if (!medicalPatterns.some(function (pattern) { return pattern.test(question); })) {
      addMessage(question, true);
      addMessage('Maaf, saya hanya dapat membantu pertanyaan yang berkaitan dengan medis, kesehatan, atau layanan rumah sakit.', false);
      input.val('');
      return;
    }
    ask(question);
  });
})(jQuery);
