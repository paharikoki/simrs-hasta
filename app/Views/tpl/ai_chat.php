<?php
$aiEndpoint = env('aiChat.endpoint', 'http://127.0.0.1:20128/v1');
$aiApiKey = env('aiChat.apiKey', '');
$aiModel = env('aiChat.model', '');
?>
<div id="ai-chat" class="ai-chat"
  data-endpoint="<?=esc($aiEndpoint, 'attr')?>"
  data-api-key="<?=esc($aiApiKey, 'attr')?>"
  data-model="<?=esc($aiModel, 'attr')?>">
  <button type="button" class="btn btn-primary ai-chat-launcher" aria-label="Buka Asisten Medis" aria-expanded="false">
    <i class="fas fa-comment-medical" aria-hidden="true"></i>
  </button>

  <section class="card card-primary direct-chat direct-chat-primary ai-chat-panel" aria-label="Asisten Medis AI" hidden>
    <div class="card-header">
      <h3 class="card-title"><i class="fas fa-user-md mr-2" aria-hidden="true"></i>Asisten Medis AI</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool ai-chat-close" title="Tutup" aria-label="Tutup chat">
          <i class="fas fa-times" aria-hidden="true"></i>
        </button>
      </div>
    </div>

    <div class="card-body">
      <div class="direct-chat-messages ai-chat-messages" aria-live="polite">
        <div class="direct-chat-msg">
          <div class="direct-chat-infos clearfix">
            <span class="direct-chat-name float-left">Asisten Medis</span>
          </div>
          <div class="direct-chat-text">Silakan tanyakan informasi medis atau layanan rumah sakit. Jangan masukkan identitas pasien. Jawaban AI bukan pengganti diagnosis dokter.</div>
        </div>
      </div>
    </div>

    <div class="card-footer">
      <form class="ai-chat-form">
        <div class="input-group">
          <textarea class="form-control ai-chat-input" rows="1" maxlength="1500" placeholder="Tulis pertanyaan medis..." aria-label="Pertanyaan medis"></textarea>
          <span class="input-group-append">
            <button type="submit" class="btn btn-primary ai-chat-send" aria-label="Kirim pertanyaan"><i class="fas fa-paper-plane" aria-hidden="true"></i></button>
          </span>
        </div>
      </form>
      <small class="ai-chat-disclaimer">Untuk edukasi dan dukungan kerja, bukan diagnosis atau kondisi gawat darurat.</small>
    </div>
  </section>
</div>
