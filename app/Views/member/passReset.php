<main>
    <div class="page-inner-narrow">
        <h1 class="page-main-title">비밀번호 재설정</h1>

        <form class="form-box" action="MFC006_01_02_01_01_01.html" method="post">
            <div class="form-field">
                <label class="form-label" for="reset-password">새 비밀번호</label>
                <input
                    class="form-input"
                    id="reset-password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="20"
                    placeholder="새 비밀번호를 입력해주세요." />
                <input
                    class="form-input"
                    name="password_confirm"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="20"
                    placeholder="새 비밀번호를 다시 한번 입력해주세요." />
                <p class="form-text">8자 이상 20자 이하, 영문자와 숫자를 각각 1자 이상 포함해주세요. 공백은 사용할 수 없습니다.</p>
            </div>

            <!-- 계속 버튼: 비밀번호 조건 충족 시 활성화 등은 개발에서 처리. -->
            <div class="form-actions">
                <button type="submit" disabled>계속</button>
            </div>
        </form>
    </div>
</main>
