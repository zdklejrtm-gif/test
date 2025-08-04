<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_head.php'; ?>

<body class="">


    <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_header.php'; ?>


    <div class="subWrap">

		<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_quick.php'; ?>

        <?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_subVisual.php'; ?>

        <div class="titleArea">
            <h3 class="sub">관심고객등록</h3>
            <h2 class="main" data-scroll="out" data-splitting="">Customer</h2>
        </div>

        <div class="container" >
    
                <div class="inner wow fadeIn" data-wow-delay="800ms" data-wow-duration="1s">
                   
				    <div class="seminar_wrap">
						<div class="inner">

							<form id="cs-reg-form">
								<div class="bg_seminar_middle">
									<div id="box_wrap">

										<h3 style="display:block;width:100%;"><strong>개인정보보호를 위한 이용자 동의사항</strong><br />"<?=$SiteName?>"는 고객님께 분양정보 제공에 필요한 최소한의 개인정보를 수집하고 있습니다.<br>이에 개인정보의 수집 및 이용에 관하여 아래와 같이 안내
											하오니 충분히 읽어 보신 후 동의하여 주시기 바랍니다.</h3>
										<div class="box_text">
											<strong>1. 수집하는 개인정보 항목</strong><br>
											관심고객등록을 통하여 아래와 같은 개인정보를 수집하고 있습니다<br><br>
											- 수집항목 : 이름, 휴대전화번호, 주소, 성별, 연령대, 서비스 이용기록, 접속 로그, 쿠키, 접속 IP 정보 등<br>
											- 개인정보 수집방법 : 홈페이지(관심고객등록 및 설문조사) , 경품 행사 응모 , 이벤트 응모 <br>
또한, 귀하께서 홈페이지의 개인정보 수집/이용, 개인정보 처리위탁의 내용에 대해 각각 「동의함」버튼 또는 「동의하지 않음」버튼을 클릭할 수 있는 절차를 마련하여, 각각의 「동의함」버튼을 클릭하면 해당 사항을 동의한 것으로 간주합니다<br><br>

											<strong>2. 개인정보의 수집 및 이용목적</strong> <br>
											개인정보 항목별 구체적인 수집 및 이용목적은 다음과 같습니다<br>

											- 이름, 전화번호 : 고지사항 전달, 불만처리 등을 위한 원활한 의사소통 경로의 확보, 새로운 서비스 및 뉴스, 이벤트 정보 등의 안내<br>
											- 이름, 주소, 전화번호 : 경품 배송에 대한 정확한 배송지의 확보<br>
											- 서비스 이용기록, 접속로그, 쿠키, 접속 IP : 방문자 통계 분석, 중복 등록 확인, 보안로직 적용<br>


											<strong>3. 개인정보의 보유 및 이용기간</strong><br>
											보유 및 이용기간 : 분양 완료 후 1년 이내 또는 개인정보 수집 및 이용목적 달성시까지<br><br>

											파기절차 : 별도 DB 이관 후 일정 기간 저장 후 파기<br>
											파기방법 : 종이 출력 정보 - 분쇄 또는 소각 / 전자 파일 정보 - 재생 불가능한 기술 방법 사용<br><br>


											<strong>4. 개인정보 수집 동의 거부권</strong><br>
											모든 고객은 동의를 거부할 수 있으며, 동의를 거부할 경우 관심고객으로 등록이 불가합니다.
										</div>
										<!--box_text  -->
										<div class="agrre1 radio text-center">
											<label class="btn_radio" style="">
												<input type="radio" name="personal1" id="agee_y" value="y" checked>
												<svg width="20px" height="20px" viewBox="0 0 20 20">
													<circle cx="10" cy="10" r="9"></circle>
													<path d="M10,7 C8.34314575,7 7,8.34314575 7,10 C7,11.6568542 8.34314575,13 10,13 C11.6568542,13 13,11.6568542 13,10 C13,8.34314575 11.6568542,7 10,7 Z" class="inner"></path>
													<path d="M10,1 L10,1 L10,1 C14.9705627,1 19,5.02943725 19,10 L19,10 L19,10 C19,14.9705627 14.9705627,19 10,19 L10,19 L10,19 C5.02943725,19 1,14.9705627 1,10 L1,10 L1,10 C1,5.02943725 5.02943725,1 10,1 L10,1 Z" class="outer"></path>
												</svg>
												<span>동의 합니다.</span>
											</label>
											<label class="btn_radio">
												<input type="radio" name="personal1" id="agee_n" value="n">
												<svg width="20px" height="20px" viewBox="0 0 20 20">
													<circle cx="10" cy="10" r="9"></circle>
													<path d="M10,7 C8.34314575,7 7,8.34314575 7,10 C7,11.6568542 8.34314575,13 10,13 C11.6568542,13 13,11.6568542 13,10 C13,8.34314575 11.6568542,7 10,7 Z" class="inner"></path>
													<path d="M10,1 L10,1 L10,1 C14.9705627,1 19,5.02943725 19,10 L19,10 L19,10 C19,14.9705627 14.9705627,19 10,19 L10,19 L10,19 C5.02943725,19 1,14.9705627 1,10 L1,10 L1,10 C1,5.02943725 5.02943725,1 10,1 L10,1 Z" class="outer"></path>
												</svg>
												<span>동의하지 않습니다.</span>
											</label>
										</div>
									</div>
									<!--box_wrap -->

                                <!-- 개인정보 취급 위탁 동의 -->
                                <div id="box_wrap">
                                    <h3><strong>개인정보 취급 위탁 동의</strong></h3>
                                    <div class="table_box">
                                        <table>
                                            <colgroup>
                                                <col style="width:50%;">
                                                <col style="width:50%;">
                                            </colgroup>
                                            <thead>
                                                <tr>
                                                    <th>수탁자</th>
                                                    <th>업무 내용</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr><td>ㅁㅁㅁㅁㅁㅁ</td><td>분양마케팅 업무대행</td></tr>
                                                <tr><td>ㅁㅁㅁㅁㅁㅁ</td><td>정보시스템 운영 및 분양안내</td></tr>
                                                <tr><td>ㅁㅁㅁㅁㅁㅁ</td><td>분양 홈페이지 관리</td></tr>
                                            </tbody>
                                        </table>
                                        <div class="agrre1 radio text-center">
                                            <label class="btn_radio">
                                                <input type="radio" name="personal2" value="y" checked>
                                                <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                    <circle cx="10" cy="10" r="9"></circle>
                                                    <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                    <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                </svg>
                                                <span>동의 합니다.</span>
                                            </label>
                                            <label class="btn_radio">
                                                <input type="radio" name="personal2" value="n">
                                                <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                    <circle cx="10" cy="10" r="9"></circle>
                                                    <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                    <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                </svg>
                                                <span>동의하지 않습니다.</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- 개인정보 입력 -->
                                <div class="tbl_frm01">
                                    <h3>개인정보등록</h3>
                                    <table width="100%">
                                        <colgroup>
                                            <col width="15%">
                                            <col width="85%">
                                        </colgroup>
                                        <tbody>
                                            <tr>
                                                <th>이름</th>
                                                <td><input type="text" name="cname" id="input-cname" class="frm_input" maxlength="17"></td>
                                            </tr>
                                            <tr>
                                                <th>휴대폰</th>
                                                <td>
                                                    <select name="p1" class="selectbox">
                                                        <option value="010">010</option>
                                                        <option value="011">011</option>
                                                        <option value="016">016</option>
                                                        <option value="017">017</option>
                                                        <option value="018">018</option>
                                                        <option value="019">019</option>
                                                    </select>
                                                    <input type="text" name="p2" id="input-p2" class="frm_input" size="6" maxlength="4">
                                                    <input type="text" name="p3" id="input-p3" class="frm_input" size="6" maxlength="4">
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>거주지역</th>
                                                <td class="address_wrap">
                                                    <div class="flex_wrap">
                                                        <select name="addr1" id="addr-1" class="selectbox">
                                                            <option value="서울특별시">서울특별시</option>
                                                            <!-- 기타 시/도 추가 -->
                                                        </select>
                                                        <select name="addr2" id="addr-2" class="selectbox"></select>
                                                        <select name="addr3" id="addr-3" class="selectbox"></select>
                                                    </div>
                                                </td>
                                            </tr>
                                            <!-- <tr>
                                                <th>선호타입</th>
                                                <td>
                                                    <div class="flex_wrap" id="interest">
                                                        <label class="checkbox"><input type="checkbox" name="info3[]" value="74A"><span>74A</span></label>
                                                        <label class="checkbox"><input type="checkbox" name="info3[]" value="84A"><span>84A</span></label>
                                                    </div>
                                                </td>
                                            </tr> -->
                                            <tr>
                                                <th>연령대</th>
                                                <td>
                                                    <div class="flex_wrap" id="age">
                                                        <label class="btn_radio">
                                                            <input type="radio" name="age" value="20대">
                                                            <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="9"></circle>
                                                                <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                                <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                            </svg>
                                                            <span>20대</span>
                                                        </label>
                                                        <label class="btn_radio">
                                                            <input type="radio" name="age" value="30대">
                                                            <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="9"></circle>
                                                                <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                                <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                            </svg>
                                                            <span>30대</span>
                                                        </label>
                                                        <label class="btn_radio">
                                                            <input type="radio" name="age" value="40대">
                                                            <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="9"></circle>
                                                                <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                                <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                            </svg>
                                                            <span>40대</span>
                                                        </label>
                                                        <label class="btn_radio">
                                                            <input type="radio" name="age" value="50대">
                                                            <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="9"></circle>
                                                                <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                                <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                            </svg>
                                                            <span>50대</span>
                                                        </label>
                                                        <label class="btn_radio">
                                                            <input type="radio" name="age" value="60대 이상">
                                                            <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="9"></circle>
                                                                <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                                <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                            </svg>
                                                            <span>60대 이상</span>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>성별</th>
                                                <td>
                                                    <div class="flex_wrap" id="sex">
                                                        <label class="btn_radio">
                                                            <input type="radio" name="sex" value="남자">
                                                            <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="9"></circle>
                                                                <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                                <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                            </svg>
                                                            <span>남자</span>
                                                        </label>
                                                        <label class="btn_radio">
                                                            <input type="radio" name="sex" value="여자">
                                                            <svg width="20px" height="20px" viewBox="0 0 20 20">
                                                                <circle cx="10" cy="10" r="9"></circle>
                                                                <path d="M10,7 C8.3,7 7,8.3 7,10 C7,11.7 8.3,13 10,13 C11.7,13 13,11.7 13,10 C13,8.3 11.7,7 10,7 Z" class="inner"></path>
                                                                <path d="M10,1 C15,1 19,5 19,10 C19,15 15,19 10,19 C5,19 1,15 1,10 C1,5 5,1 10,1 Z" class="outer"></path>
                                                            </svg>
                                                            <span>여자</span>
                                                        </label>
                                                    </div>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>

								<div class="btn_confirm">
									<label class="btn_submitwrap">
										<input type="submit" id="btn-application" class="disN" style="cursor:pointer;" value="">
										<span class="btn_submit">등록하기</span>
									</label>
								</div>

                            </div>
                        </form>


						</div>
					</div><!-- // seminar_wrap -->
    
                    
                </div>
    
        </div><!-- // container -->           
	</div> <!-- subWrap -->

	<?php include $_SERVER["DOCUMENT_ROOT"].'/index/inc/_footer.php'; ?>



    <script type="text/javascript" src="/index/js/jquery.nice-select.js?v=<?=genTimeStamp()?>"></script>
	<script type="text/javascript" src="/index/js/common.js"></script>
    <script type="text/javascript" src="/index/js/ui.js?v=<?=genTimeStamp()?>"></script>
	<script>
$(document).ready(function () {
    const jsonPath = 'address.json';
    const addr1 = document.getElementById('addr-1');
    const addr2 = document.getElementById('addr-2');
    const addr3 = document.getElementById('addr-3');
    let data = null;

    // 주소 데이터 로드 및 자동 선택
    fetch(jsonPath)
        .then(res => res.json())
        .then(json => {
            data = json.features;

            const sidoSet = new Set(data.map(f => f.properties.sidonm));
            addr1.innerHTML = '';
            sidoSet.forEach(sido => {
                const option = document.createElement('option');
                option.value = sido;
                option.textContent = sido;
                addr1.appendChild(option);
            });

            addr1.value = '서울특별시';
            setSgg('서울특별시', () => {
                addr2.value = '성동구';
                setEmd('서울특별시', '성동구', () => {
                    addr3.value = '성수2가1동';
                });
            });
        })
        .catch(e => {
            console.error('주소 JSON 로드 실패:', e);
        });

    addr1.addEventListener('change', () => {
        setSgg(addr1.value);
        addr2.dispatchEvent(new Event('change'));
    });

    addr2.addEventListener('change', () => {
        setEmd(addr1.value, addr2.value);
    });

    function setSgg(selectedSido, callback) {
        const filtered = data.filter(f => f.properties.sidonm === selectedSido);
        const sggSet = new Set(filtered.map(f => f.properties.sggnm));
        addr2.innerHTML = '';
        sggSet.forEach(sgg => {
            const option = document.createElement('option');
            option.value = sgg;
            option.textContent = sgg;
            addr2.appendChild(option);
        });

        if (addr2.options.length > 0) {
            addr2.selectedIndex = 0;
            setEmd(selectedSido, addr2.value, callback);
        } else {
            addr3.innerHTML = '';
            if (callback) callback();
        }
    }

    function setEmd(selectedSido, selectedSgg, callback) {
        const filtered = data.filter(f =>
            f.properties.sidonm === selectedSido && f.properties.sggnm === selectedSgg);

        addr3.innerHTML = '';
        filtered.forEach(f => {
            const adm_nm = f.properties.adm_nm;
            const prefix = selectedSido + ' ' + selectedSgg + ' ';
            let emdName = adm_nm.startsWith(prefix) ? adm_nm.slice(prefix.length) : adm_nm;

            const option = document.createElement('option');
            option.value = emdName;
            option.textContent = emdName;
            addr3.appendChild(option);
        });

        if (addr3.options.length > 0) {
            addr3.selectedIndex = 0;
        }

        if (callback) callback();
    }

    // 유효성 검사 + Ajax 전송
    $(document).on('click', '#btn-application', function (e) {
        e.preventDefault();

        if ($('input[name=personal1]:checked').val() === 'n') {
            alert('개인정보 활용에 동의해 주세요');
            return;
        }

        if ($('input[name=personal2]:checked').val() === 'n') {
            alert('개인정보 활용에 동의해 주세요');
            return;
        }

        if ($('#input-cname').val().trim() === '') {
            alert('이름을 입력해주세요');
            return;
        }

        if ($('#input-p2').val().trim() === '' || $('#input-p3').val().trim() === '') {
            alert('휴대폰 번호를 입력해주세요');
            return;
        }

        if ($("#age").find("input:checked").length == 0) {
            alert("연령대를 선택해주세요");
            $("#age").focus();
            return;
        }

        if ($("#sex").find("input:checked").length == 0) {
            alert("성별을 선택해주세요");
            $("#sex").focus();
            return;
        }

        const form = document.getElementById('cs-reg-form');
        const formData = new FormData(form);

        fetch('customer_data.php', {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert('오류 발생: ' + data.message);
            }
        })
        .catch(err => {
            alert('통신 실패: ' + err);
        });
    });
});
</script>



</body>

</html>