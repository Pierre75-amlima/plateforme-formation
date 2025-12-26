import { library } from '@fortawesome/fontawesome-svg-core';
import { 
  faSignOutAlt, 
  faPhone, 
  faEnvelope, 
  faGraduationCap, 
  faChalkboardTeacher, 
  faSearch 
} from '@fortawesome/free-solid-svg-icons';

export function registerIcons() {
  library.add(
    faSearch,
    faChalkboardTeacher,
    faGraduationCap,
    faPhone,
    faEnvelope,
    faSignOutAlt
  );
}