/*
 * ParsVT Requirements Checker
 * Copyright (C) 2026 ParsVT. Developers: Hamid Rabiei, Mohammad Hadadpour.
 *
 * This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published
 * by the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program. If not, see <https://www.gnu.org/licenses/>.
 */
document.addEventListener('DOMContentLoaded', function(event) {

	var nVer = navigator.appVersion;
	var nAgt = navigator.userAgent;
	var browserName = navigator.appName;
	var fullVersion = '' + parseFloat(navigator.appVersion);
	var majorVersion = parseInt(navigator.appVersion, 10);
	var nameOffset, verOffset, ix;

	//In Opera, the true version is after "OPR" or after "Version"
	if ((verOffset = nAgt.indexOf('OPR')) != -1) {
		browserName = 'Opera';
		fullVersion = nAgt.substring(verOffset + 4);
		if ((verOffset = nAgt.indexOf('Version')) != -1)
			fullVersion = nAgt.substring(verOffset + 8);
	}
	//In MS Edge on Android/iOS, the true version is after "EdgA"/"EdgiOS"
	else if ((verOffset = nAgt.indexOf('EdgA')) != -1) {
		browserName = 'Microsoft Edge';
		fullVersion = nAgt.substring(verOffset + 5);
	}
	else if ((verOffset = nAgt.indexOf('EdgiOS')) != -1) {
		browserName = 'Microsoft Edge';
		fullVersion = nAgt.substring(verOffset + 7);
	}
	//In MS Edge, the true version is after "Edg" in userAgent
	else if ((verOffset = nAgt.indexOf('Edg')) != -1) {
		browserName = 'Microsoft Edge';
		fullVersion = nAgt.substring(verOffset + 4);
	}
	//In MSIE, the true version is after "MSIE" in userAgent
	else if ((verOffset = nAgt.indexOf('MSIE')) != -1) {
		browserName = 'Microsoft Internet Explorer';
		fullVersion = nAgt.substring(verOffset + 5);
	}
	//In Chrome, the true version is after "Chrome"
	else if ((verOffset = nAgt.indexOf('Chrome')) != -1) {
		browserName = 'Chrome';
		fullVersion = nAgt.substring(verOffset + 7);
	}
	//In Safari, the true version is after "Safari" or after "Version"
	else if ((verOffset = nAgt.indexOf('Safari')) != -1) {
		browserName = 'Safari';
		fullVersion = nAgt.substring(verOffset + 7);
		if ((verOffset = nAgt.indexOf('Version')) != -1)
			fullVersion = nAgt.substring(verOffset + 8);
	}
	//In Firefox, the true version is after "Firefox"
	else if ((verOffset = nAgt.indexOf('Firefox')) != -1) {
		browserName = 'Firefox';
		fullVersion = nAgt.substring(verOffset + 8);
	}
	//In most other browsers, "name/version" is at the end of userAgent
	else if ((nameOffset = nAgt.lastIndexOf(' ') + 1) <
		(verOffset = nAgt.lastIndexOf('/'))) {
		browserName = nAgt.substring(nameOffset, verOffset);
		fullVersion = nAgt.substring(verOffset + 1);
		if (browserName.toLowerCase() == browserName.toUpperCase()) {
			browserName = navigator.appName;
		}
	}
	//Trim the fullVersion string at semicolon/space if present
	if ((ix = fullVersion.indexOf(';')) != -1)
		fullVersion = fullVersion.substring(0, ix);
	if ((ix = fullVersion.indexOf(' ')) != -1)
		fullVersion = fullVersion.substring(0, ix);

	majorVersion = parseInt('' + fullVersion, 10);
	if (isNaN(majorVersion)) {
		fullVersion = '' + parseFloat(navigator.appVersion);
		majorVersion = parseInt(navigator.appVersion, 10);
	}

	var test_canvas = document.createElement('canvas') //Try and create sample canvas element
	var HMTL5 = (test_canvas.getContext) ? true : false

	var OSName = 'Unknown';
	if (window.navigator.userAgent.indexOf('Windows NT 10.0') != -1) OSName = 'Windows 10/11';
	if (window.navigator.userAgent.indexOf('Windows NT 6.3') != -1) OSName = 'Windows 8.1';
	if (window.navigator.userAgent.indexOf('Windows NT 6.2') != -1) OSName = 'Windows 8';
	if (window.navigator.userAgent.indexOf('Windows NT 6.1') != -1) OSName = 'Windows 7';
	if (window.navigator.userAgent.indexOf('Windows NT 6.0') != -1) OSName = 'Windows Vista';
	if (window.navigator.userAgent.indexOf('Windows NT 5.1') != -1) OSName = 'Windows XP';
	if (window.navigator.userAgent.indexOf('Windows NT 5.0') != -1) OSName = 'Windows 2000';
	if (window.navigator.userAgent.indexOf('Mac') != -1) OSName = 'Mac/iOS';
	if (window.navigator.userAgent.indexOf('X11') != -1) OSName = 'UNIX';
	if (window.navigator.userAgent.indexOf('Linux') != -1) OSName = 'Linux';
	var yes = '<svg viewBox="0 0 448 512" class="check" aria-hidden="true" focusable="false"><use href="#icon-check" xlink:href="#icon-check"></use></svg>';
	var no = '<svg viewBox="0 0 384 512" class="xmark" aria-hidden="true" focusable="false"><use href="#icon-xmark" xlink:href="#icon-xmark"></use></svg>';

	function setText(id, value) {
		var el = document.getElementById(id);
		if (el) el.textContent = value;
	}

	function setIcon(id, html) {
		var el = document.getElementById(id);
		if (el) el.innerHTML = html;
	}

	setText('screenheight1', screen.height);
	setIcon('screenheight2', (screen.height < 768 ? no : yes));

	setText('screenwidth1', screen.width);
	setIcon('screenwidth2', (screen.width < 1025 ? no : yes));

	setText('userAgent1', navigator.userAgent);
	setIcon('userAgent2', yes);

	setText('cookieEnabled1', navigator.cookieEnabled);
	setIcon('cookieEnabled2', (navigator.cookieEnabled ? yes : no));

	setText('browserName1', browserName + ' v' + fullVersion);
	setIcon('browserName2', yes);

	setText('HTML1', HMTL5);
	setIcon('HTML2', (HMTL5 ? yes : no));

	setText('OS1', OSName);
	setIcon('OS2', yes);
});
