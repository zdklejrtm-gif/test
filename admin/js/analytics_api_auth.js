
function initAuth(){

	var pHeader = {"alg":"RS256","typ":"JWT"}
	var sHeader = JSON.stringify(pHeader);
	var token;

	var pClaim = {};
	pClaim.aud = "https://www.googleapis.com/oauth2/v3/token";
	pClaim.scope = "https://www.googleapis.com/auth/analytics.readonly";
	pClaim.iss = "xi-raffiner@xi-raffiner.iam.gserviceaccount.com";
	pClaim.exp = KJUR.jws.IntDate.get("now + 1hour");
	pClaim.iat = KJUR.jws.IntDate.get("now");

	var sClaim = JSON.stringify(pClaim);
	var key = "-----BEGIN PRIVATE KEY-----\nMIIEvgIBADANBgkqhkiG9w0BAQEFAASCBKgwggSkAgEAAoIBAQCgxtCglvZCUwZ5\nCf1yox9rus9cjC02tuNNvq4cD9zp8wlfOr4UULMFfW0Bh+TO9LcU0NuVGy+S94Ul\n5yEebkk1/T58pm+CPEwzt6cXXZA8tWXYWWZw9IxaOq5tgdkfKMmrSdjuSvnCW5IL\neTEgu6XNFMfWkaCnYnWhdEsldnBW19zMyHUSUyj8tSqDb9bW81hd4tt2SB1O20VG\nZlO6IbYUnWB3PFJRCAhyeS5ulcfuZuivEnr69GSyF0P9TWnRPWEEYgDgjzJoLR7P\n315/JJEHITvt4CHcY/f6GEh/qU7zn0VM9deEz3VSdH8plpqSvU9eIjeJ/uaZITS+\nrYUL1H07AgMBAAECggEAIVEx+KVwAMyNwdV1JSVypHOA9y/BSt5ZeknycLRE1mJb\n5dUZgMI8Zv3X8gJEQzLpIbIqXtrUYANVH0anUVQPbdW99jzTTMzMCcecI7Zq5nm8\n0jmshenXj/crIFxRLyjXqdxSzQbSfRlWyXPi32KjeD0/MFLbVPSNZdjgnbHOk+Ax\njCIvKSC1tWweRvWsVLfXUWtrzA8M7IUGuwgLXDEw1BVyJ85UTv/gBmikyRo3uFKt\ni3dkowZwwZQJw+MGJwk+E+aPd/EOHvdhvoXtWsqj9pD7HoI2DUv6mJN90vguI1/u\ngY19dRkty55AcWxoDrC/hqz01iG8A+sL+DbCwnfO2QKBgQDYE7vay6YjO8LAx+ez\nbdaP6B2adxZClM4G0DCFDndeompP7kJpfc4hOY/q31Hw9G7tCcaZRwdG+aq33tlv\n8AH7gx8K2OoW8z/KKD6HjqH9a6SwjVc/suYReNo0L4a4xWtS6gkwYr+tJnB7QitD\nwthfGa6Bb4njQZmLJuxu8w70XwKBgQC+e2pMvZ72q9tw0ZF2qb7Q1+OUSQ0nb1nF\nDHd5DM6lYpYsM7C2mlV2FH/e4yWWzSLeccy8xKAxpPS7K2z7Z9AGiV+zPD67grJk\ngmMbzaghURZPB4nL6N+24S/ImnDxiQoCFEhp73ARq9+Ynd61xp+y7ASoOmpqqiD9\nSAFr4NCEpQKBgQCVZr+i/uB2yCFWrmIUfEO46ONfJCwuCTmTGGwT8/axZldfwPwG\neMgHzQcnfRXpJvlzyCibXrM3bfWOgPWTIj4cq4LROz5QdAyNONpTXFnBIaaTtIa5\nMndFaWxmXN4n78jPYabM39psXIG1mADWL2jwCI/SS07p5TfHMTiVVlXmvQKBgEFc\nZ+VdS6ao4eucfaWSKX/QFK9VQcY+VzdeR8CpvF7TrWQNeJ2v55NVBWud1dAhI83g\njrhXYACo8bEn/YVm4eLcUJJYIc6F0mDavNdVglOsV1NW6tmlVt6R9quHEypOM7jy\n7MYs+u+VYmwj/7+wICxtAEwZf1qKdjdy9cnmoqZhAoGBANLYdVH1jF901NJD3zAh\nW5BCsoJEM3r7dsnYkuM9c/NkVWURXpPGIbdPRaWiACS3WaGtCN43spiMkBOtpb/i\nuE/G/5DQ4cc2s6tUS7u1TguWBCLv/xqZHnZr6/agW7fLkrxiDxmgoQZHujuTdkq4\nJk58stXZgv0G2JF25nmvvurh\n-----END PRIVATE KEY-----\n"

	var sJWS = KJUR.jws.JWS.sign(null, sHeader, sClaim, key);

	var XHR = new XMLHttpRequest();
	var urlEncodedData = "";
	var urlEncodedDataPairs = [];

	urlEncodedDataPairs.push(encodeURIComponent("grant_type") + '=' + encodeURIComponent("urn:ietf:params:oauth:grant-type:jwt-bearer"));
	urlEncodedDataPairs.push(encodeURIComponent("assertion") + '=' + encodeURIComponent(sJWS));
	urlEncodedData = urlEncodedDataPairs.join('&').replace(/%20/g, '+');

	// We define what will happen if the data are successfully sent
	XHR.onreadystatechange=function(){
		
		if(XHR.readyState == 4 && XHR.status == 200){
			var response = JSON.parse(XHR.responseText);
			token = response["access_token"];			
			gapi.client.setToken({access_token:token})
			queryAccounts();
			
		}else{
			//console.log(XHR.readyState);
		}
		
	
	};

	XHR.open('POST', 'https://www.googleapis.com/oauth2/v3/token');
	XHR.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	XHR.send(urlEncodedData);
}




function queryAccounts() {
// Load the Google Analytics client library.
  gapi.client.load('analytics', 'v3').then(function() {

	// Get a list of all Google Analytics accounts for this user

	 gapi.client.analytics.management.accounts.list().then(function(result){
	  
	  console.log(result);
	  });;  

	 gapi.client.analytics.management.webproperties.list(
		  {'accountId': '180543820'})
		.then(initStats)
		.then(null, function(err) {
		  // Log any errors.
		  console.log(err);
	  });

  });
}
