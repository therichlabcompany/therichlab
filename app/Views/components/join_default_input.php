<?php
    $mode = $mode ?? 'create'; // create | edit

    $isEdit = ($mode === 'edit');
    $phoneLocked = (bool) ($phoneLocked ?? $isEdit);
    $phoneButtonLabel = $phoneButtonLabel ?? ($isEdit ? '다시 인증' : '인증');
?>
<div class="form-field">
    <label class="form-label" for="email">이메일 <b>*</b></label>
    <div class="combo">

        <input
            class="form-input"
            id="email"
            name="email"
            type="email"
            placeholder="이메일을 입력해주세요."
            value="<?= esc($user['email'] ?? '') ?>"
            <?= $phoneLocked ? 'readonly' : '' ?>
        />

        <?php if (!$isEdit): ?>
            <button type="button" id="btnEmailCheck">중복 확인</button>
        <?php endif; ?>

    </div>
    <?php if ($isEdit): ?>
        <p class="form-text email-edit-notice">이메일은 가입 후 변경할 수 없습니다.</p>
    <?php else: ?>
        <p id="emailCheckMessage" class="form-text" aria-live="polite"></p>
    <?php endif; ?>
</div>

<div class="form-field">
    <label class="form-label" for="password">비밀번호 <b>*</b></label>

    <?php if (!$isEdit): ?>
        <!-- 가입 -->
        <input
            class="form-input"
            id="password"
            name="password"
            type="password"
            minlength="8"
            maxlength="20"
            value=""
            autocomplete="new-password"
            placeholder="비밀번호를 입력해주세요."
        />

    <?php else: ?>
        <!-- 수정 -->
        <div class="combo">
            <input
                class="form-input"
                type="password"
                value="********"
                readonly
            />
            <button type="button" id="btnPasswordReset" onclick="location.href='<?= base_url('mypage/password-reset') ?>'">
                비밀번호 재설정
            </button>
        </div>
    <?php endif; ?>
</div>

<?php if (!$isEdit): ?>
<div class="form-field">
    <label class="form-label" for="password-confirm">비밀번호 확인 <b>*</b></label>
    <input
        class="form-input"
        id="password-confirm"
        name="password_confirm"
        type="password"
        minlength="8"
        maxlength="20"
        value=""
        autocomplete="new-password"
        placeholder="비밀번호를 다시한번 입력해주세요."
    />
    <p class="form-text">8자 이상 20자 이하, 영문자와 숫자를 각각 1자 이상 포함해주세요. 공백은 사용할 수 없습니다.</p>
</div>
<?php endif; ?>

<div class="form-field">
    <label class="form-label" for="phone">휴대폰 번호 <b>*</b></label>
    <div class="combo">

        <input
            class="form-input"
            id="phone"
            name="phone"
            type="tel"
            placeholder="휴대폰 번호를 입력해주세요."
            value="<?= esc($user['phone'] ?? '') ?>"
            <?= $isEdit ? 'readonly' : '' ?>
        />

        <button
            type="button"
            id="btnPhoneCheck"
            data-default-label="<?= esc($phoneButtonLabel) ?>"
            data-complete-label="다시 인증"
        >
            <?= esc($phoneButtonLabel) ?>
        </button>

    </div>
</div>

<div class="form-field">
    <label class="form-label" for="name">이름 <b>*</b></label>
    <input
        class="form-input"
        id="name"
        name="name"
        type="text"
        placeholder="휴대폰 본인인증 후 자동 입력됩니다."
        value="<?= esc($user['name'] ?? '') ?>"
        readonly
    />
    <p class="form-text">이름은 휴대폰 본인인증 결과로만 등록·변경됩니다.</p>
</div>

<?php
$birthValue = preg_replace('/[^0-9]/', '', (string) ($user['birth'] ?? ''));
$genderValue = strtoupper(trim((string) ($user['gender'] ?? '')));
$genderLabel = $genderValue === 'M' ? '남성' : ($genderValue === 'F' ? '여성' : '');
?>
<div class="form-field">
    <label class="form-label" for="birth">생년월일 <b>*</b></label>
    <input class="form-input" id="birth" name="birth" type="text" value="<?= esc($birthValue) ?>" placeholder="휴대폰 본인인증 후 자동 입력됩니다." readonly />
</div>

<div class="form-field">
    <label class="form-label" for="gender-display">성별 <b>*</b></label>
    <input class="form-input" id="gender-display" type="text" value="<?= esc($genderLabel) ?>" placeholder="휴대폰 본인인증 후 자동 입력됩니다." readonly />
    <input type="hidden" id="gender" name="gender" value="<?= esc($genderValue) ?>" />
    <p class="form-text">이름, 생년월일, 성별은 휴대폰 본인인증 결과로만 등록·변경됩니다.</p>
</div>
